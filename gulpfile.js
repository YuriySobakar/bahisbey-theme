// підключення пакету Gulp до проєкту
const gulp = require('gulp');
const del = require('del'); // Плагін для видалення папки "assets" очищення кешу Gulp
const cache = require('gulp-cache'); // Плагін для кешування результатів виконання завдань Gulp

// для кешування результатів обробки файлів у Gulp. 
// Він дозволяє зберігати оброблені файли в кеші та використовувати їхні результати при наступних запусках Gulp - завдань
const newer = require('gulp-newer'); // Плагін для кешування через перевірку новизни файлів

const sass = require('gulp-sass')(require('sass')); // підключення пакету Gulp-Sass до проєкту. Використвується для обробки файлів SCSS 
const autoprefixer = require('gulp-autoprefixer'); // підключення плагіну для створення вендорних префіксів CSS для різних браузерів

// це плагін для Gulp, який призначений для мінімізації (зменшення обсягу) файлів JavaScript. 
// Мінімізація JS полягає в видаленні зайвих пробілів, переносів рядків, коментарів та інших зайвих.
const terser = require('gulp-terser'); // Замінив gulp-uglify на gulp-terser

// це плагін для Gulp, який дозволяє створювати і використовувати карту походження (sourcemap) для вашого коду CSS та JavaScript.
const sourcemaps = require('gulp-sourcemaps');

const include = require('gulp-include'); // Використовую для імпорту JS-файлів
const gulpIf = require('gulp-if'); // Для різних режимів (development і production)

const imagemin = require('gulp-imagemin'); // Плагін для стискання картинок (версія 7.1.0 є найоптимальнішою)
const rename = require('gulp-rename'); // Для додавання у назву файлів CSS суфіксу "min"

// 14-10-2023
const browserSync = require('browser-sync').create(); // для автоматичного оновлення сторінки, якщо вненено зміни у файли


// 26-11-2023 Обробники помилок
const notify = require('gulp-notify');
const plumber = require('gulp-plumber');

// 26-11-2023 Використовуйте gulp-cached та gulp-remember, щоб кешувати результати компіляції SCSS та запам'ятовувати їх для подальшого використання
const cached = require('gulp-cached');
const remember = require('gulp-remember');
const groupCssMediaQueries = require('gulp-group-css-media-queries');

// 10-12-2023 для мінімізації CSS в режимі розробки
const cleanCSS = require('gulp-clean-css'); // Стиснення CSS



// 11-11-2023. Автоматичне оновлення версії теми. Вона створюється із дати і додається в кінець версії, яка вказана у файлі "src/style-with-auto-update-version.css"
// Змінна "@current_date_and_time" замінюється на дату і час, щоб браузер не кешував оновлені файли
const replace = require('gulp-replace'); // Для заміни у файлах
const dateFormat = require('dateformat'); // Для форматування дати. Встановлена старіша версія dateformat@2.2.0

gulp.task('updateThemeVersion', () => {
	const currentDate = dateFormat(new Date(), 'mmHHss'); // Форматування поточної дати для версії. Використовується місяць + година + секунди

	return gulp.src('src/style-with-auto-update-version.css') // Джерельний файл
		.pipe(replace(/@current_date_and_time/g, currentDate)) // Заміна змінної "@current_date_and_time" нв версію на основі часу
		.pipe(rename('style.css')) // Файл із оновленою версією
		.pipe(gulp.dest('./'));
});
/**/


// Різні режими робити для виконання різних завдань (використовується плагін "gulp-if")
const isBuild = process.argv.includes('--build');
const isDev = !isBuild;


// Завдання для компіляції SCSS
gulp.task('scss', () => {
	return gulp.src('src/scss/**/*.scss')
		// Додаємо обробник помилок
		.pipe(plumber( // Виведення сповіщення про помилку
			notify.onError({
				title: "SCSS",
				message: "Error: <%= error.message %>"
			})
		))
		//.pipe(gulpIf(isDev, sourcemaps.init())) // Створення карти файлів в режимі розробки
		.pipe(sourcemaps.init()) // Створення карти файлів

		//.pipe(cached('styles')) // Кешує результати компіляції SCSS
		.pipe(sass({ outputStyle: 'expanded' }), sass().on('error', sass.logError))
		.pipe(gulpIf(isBuild, groupCssMediaQueries())) // Групування медіа-запитів

		.pipe(autoprefixer({ overrideBrowserslist: ['last 5 versions'] })) // Додавання вендорних префіксів до властивостей CSS

		// Розкоментувати, якщо треба не стиснений файл
		//.pipe(gulp.dest('assets/css')) // Папка для збереження файлів

		.pipe(gulpIf(isBuild, cleanCSS())) // Стиснення CSS в режимі розробки

		.pipe(rename({ suffix: '.min' })) // Додайте цей рядок для додавання у назву стилів суфіксу "min"
		//.pipe(gulpIf(isDev, sourcemaps.write('./maps'))) // Збереження карти файлів в режимі розробки
		.pipe(sourcemaps.write('./maps')) // Збереження карти файлів

		//.pipe(remember('styles')) // Запам'ятовує результати компіляції SCSS для подальшого використання
		.pipe(gulp.dest('assets/css'))
		.pipe(browserSync.stream()) // Автоматичне оновлення сторінки в браузері
});


// Завдання для об'єднання та мінімізації скриптів JS
gulp.task('js', () => {
	return gulp.src('src/js/*.js') // Вибрати файли скриптів лише в кореневій папці, у підпапці будуть частини скриптів для імпорту
		// Додаємо обробник помилок
		.pipe(plumber( // Виведення сповіщення про помилку
			notify.onError({
				title: "JS",
				message: "Error: <%= error.message %>"
			})
		))
		.pipe(gulpIf(isDev, sourcemaps.init())) // Створення карти файлів в режимі розробки
		.pipe(include()) // Імпортую JS-файли
		.pipe(gulpIf(isBuild, terser())) // Мінімізувати код
		.pipe(rename({ suffix: '.min' })) // Додати суфікс до мінімізованих файлів
		.pipe(gulpIf(isDev, sourcemaps.write('./maps'))) // Збереження карти файлів в режимі розробки
		.pipe(gulp.dest('assets/js')) // Збереження вихідних файлів у папку
		.pipe(browserSync.stream()) // Автоматичне оновлення сторінки в браузері
});


// Задача для оптимізації зображень
gulp.task('images', () => {
	return gulp.src(['src/img/**/*.+(png|jpg|jpeg|gif|svg)', '!src/img/icons.svg']) // SVG-спрайт іконок icons.svg не оптимізовувати
		// Додаємо обробник помилок
		.pipe(plumber( // Виведення сповіщення про помилку
			notify.onError({
				title: "IMAGES",
				message: "Error: <%= error.message %>"
			})
		))
		.pipe(newer('assets/img')) // Перевірка новизни файлів
		.pipe(gulpIf(isBuild, imagemin())) // Оптимізація зображень
		.pipe(gulp.dest('assets/img')) // Збереження оптимізованих зображень

		// Копіюємо SVG-спрайт іконок icons.svg у папку assets/img
		.pipe(gulp.src('src/img/icons.svg'))
		.pipe(gulp.dest('assets/img'));
});


// Задача для копіювання шрифтів (треба буде зробити конвертування)
gulp.task('fonts', () => {
	return gulp.src('src/fonts/**/*.woff2')
		// Додаємо обробник помилок
		.pipe(plumber( // Виведення сповіщення про помилку
			notify.onError({
				title: "FONTS",
				message: "Error: <%= error.message %>"
			})
		))
		.pipe(gulp.dest('assets/fonts'));
});



// Завдання для видалення папки "assets" очищення кешу Gulp (щоб не збирати застарілі іайли, які були видалені з папки "src")
// Завдання глючить, видає помилку, тому поки не використовую його
gulp.task('clean', () => {
	return del(['assets']).then(() => { // Видалення папки "assets"
		cache.clearAll(); // Очистити кеш
	});
});



// Завдання для спостереження за змінами
gulp.task('watch', () => {
	// Автоматичне оновлення style.css при зміні джерельного файлу із версією теми.
	gulp.watch('src/style-with-auto-update-version.css', gulp.series('updateThemeVersion'));

	gulp.watch('src/scss/**/*.scss', gulp.series('updateThemeVersion', 'scss')).on('change', (event) => {
		console.log(`File ${event} was changed, running tasks...`);
	});

	gulp.watch('src/js/**/*.js', gulp.series('updateThemeVersion', 'js')).on('change', (event) => {
		console.log(`File ${event} was changed, running tasks...`);
	});

	gulp.watch('src/img/**/*.*', gulp.series('images')).on('change', (event) => {
		console.log(`File ${event} was changed, running tasks...`);
	});


	gulp.watch(['./**/*.po']).on('change', browserSync.reload); // Автоматичне оновлення сторінки в браузері при зміні файлів перекладу
	gulp.watch(['./**/*.php']).on('change', browserSync.reload); // Автоматичне оновлення сторінки в браузері при зміні файлів PHP


	browserSync.init({
		// Change the default port
		ui: {
			port: 3001
		},
		proxy: 'http://localhost/wordpress/', // Замініть це на вашу адресу сайту (я використовую сервер MAMP)

		// browser: "google chrome", // Open the site in Chrome
		// Don't show any notifications in the browser.
		notify: false,
		https: false, // https://browsersync.io/docs/options#option-https

		// Встановлюємо спеціальні куки, щоб потім їх вказати в налаштуваннях WP-Rocket для відключення кешування
		middleware: [
			(req, res, next) => {
				res.setHeader('Set-Cookie', 'bs-mode=development');
				next();
			},
		],
	});
});


// Завдання за замовчуванням
gulp.task('default', gulp.series('clean', 'updateThemeVersion', 'scss', 'js', 'images', 'fonts', 'watch'));

// Завдання для продакшену (треба вказати інший перелік завдань)
gulp.task('build', gulp.series('clean', 'updateThemeVersion', 'scss', 'js', 'images', 'fonts', 'watch'));