jQuery(document).ready(function($) {

  // Header Navbar toggler function
    $('.navbar-toggler').click(function() {
      var icon = $(this).find('span');
      if (icon.hasClass('navbar-toggler-icon')) {
        icon.fadeOut(300, function() {
          $(this).removeClass('navbar-toggler-icon').addClass('bi bi-x fs-2').fadeIn(300);
        });
      } else {
        icon.fadeOut(300, function() {
          $(this).removeClass('bi bi-x fs-2').addClass('navbar-toggler-icon').fadeIn(300);
        });
      }
    });

    const homePageContentId = '#home-page-container';
    const sideNavListClass = '.home-content-side-navigation-items';
    const isHomePage = $(homePageContentId).length > 0;

    if (isHomePage) {
      const titleTags = $(homePageContentId + ' h2');

       if (titleTags.length) {
        titleTags.each(function(index, titleObj) {
          const navItemText = $(titleObj).text().trim();
          const uniqueId = navItemText + String(index);
          
          $(titleObj).attr('id', uniqueId);
          $(sideNavListClass).append(
            '<li class="home-content-side-navigation-item mb-3">' +
            '<a href="#'+ navItemText +
            index +
            '" class="home-content-side-navigation-link ">' +
             navItemText +
            '</a>' +
            '</li>'
          )
        });
       }
    }

  

  // Home page hero text exerpt function
  // function collapseText(config) {
  //   const heroArticle = $(config.container);
  //   const originalHeight = heroArticle[0].scrollHeight;

  //   // Calculate the height to show 30% of the text, considering full lines
  //   const lineHeight = parseInt(heroArticle.css('line-height'), 10);
  //   const totalLines = Math.floor(originalHeight / lineHeight);
  //   const visibleLines = Math.ceil(totalLines * 0.3);
  //   const collapsedHeight = visibleLines * lineHeight;

  //   heroArticle.css('height', collapsedHeight + 'px').addClass('collapsed');

  //   $(config.readMoreWrapper).click(function() {
  //     if (heroArticle.hasClass('collapsed')) {
  //       heroArticle.removeClass('collapsed').css('height', originalHeight + 'px');
  //       $(config.readMoreText).text('Read less');
  //       $(config.readMoreArrow).removeClass('bi-caret-down-fill').addClass('bi-caret-up-fill');
  //     } else {
  //       heroArticle.addClass('collapsed').css('height', collapsedHeight + 'px');
  //       $(config.readMoreText).text('Read more');
  //       $(config.readMoreArrow).removeClass('bi-caret-up-fill').addClass('bi-caret-down-fill');
  //     }
  //   });
  // }

  // const homeHeroArticle = {
  //   container: $('.hero-article'),
  //   readMoreWrapper: $('.hero-read-more-wrapper'),
  //   readMoreText: $('.hero-read-more'),
  //   readMoreArrow: $('.hero-read-more-arrow')
  // }
  
  // if (homeHeroArticle.container.length > 0) {
  //   collapseText(homeHeroArticle);
  // }

  // Home page question opener function
  const openedIconClass = 'home-content-block-article-opened-icon bi bi-dash-circle fs-1';
  const closedIconClass = 'home-content-block-article-closed-icon bi bi-plus-circle fs-1';
  let questionIcon = $('.home-content-block-article-closed-icon');

  function toggleQuestion(
    classIconToChange,
    classIconOnChange,
    questionIconToChange,
    questionTextToChange
  ) {
    questionIconToChange.fadeOut(150);
    questionIconToChange.removeClass(classIconToChange);
    questionIconToChange.addClass(classIconOnChange);
    questionIconToChange.fadeIn();
    questionTextToChange.slideToggle('slow');
  }

  questionIcon.on('click',function() {
    const questionIndex = $(this).data('index');
    const questionIcon = $('#question-icon-' + questionIndex);
    const questionText = $('#question-text-' + questionIndex);
    let isQuestionClosed = questionIcon.hasClass('home-content-block-article-closed-icon');

    if (isQuestionClosed) {
      toggleQuestion(
        closedIconClass, 
        openedIconClass, 
        questionIcon,
        questionText
      );
    } else {
      toggleQuestion(
        openedIconClass,
        closedIconClass,
        questionIcon,
        questionText
      );
    }
  })

  //  hide scroll-up button
  const scrollButton = $('.scroll-up-button');
  const threshold = 100;

  $(window).on('scroll', function() {
    const scrollTop = $(window).scrollTop();
    const docHeight = $(document).height();
    const winHeight = $(window).height();

    if (scrollTop < threshold) {
      scrollButton.stop(true, true).slideUp();
    }

    else if (scrollTop + winHeight >= docHeight - threshold) {
      scrollButton.stop(true, true).slideUp();
    } else {
      scrollButton.stop(true, true).slideDown();
    }
  });

  if ($(window).scrollTop() >= threshold && $(window).scrollTop() + $(window).height() < $(document).height() - threshold) {
    scrollButton.show();
  }
});