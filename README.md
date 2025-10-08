# Bahisbey - Custom WordPress Theme

This repository contains "Bahisbey," a custom WordPress theme designed for high performance and a modern development workflow. It serves as a showcase of best practices in WordPress theme development, including asset bundling, dependency management, and code organization.

The theme is built using **Gulp.js** to automate tasks and **SCSS** for advanced and maintainable styling. It's structured to be easily maintainable and scalable.

---

### Core Features & Technology Stack

- **Development Workflow:**

  - **Gulp.js:** For task automation, including compiling assets, optimizing images, and minifying files for production.
  - **SCSS (Sass):** Advanced CSS pre-processor for modular, reusable, and organized stylesheets.
  - **BrowserSync:** Enables live-reloading in the browser during development for instant feedback.
  - **NPM:** Manages all development dependencies.

- **WordPress & Content Management:**

  - **Advanced Custom Fields (ACF):** The theme is designed to be used with the ACF plugin to create flexible and powerful content structures. The standard WordPress editor is disabled on pages with custom templates in favor of ACF fields.
  - **Classic Editor:** Recommended for a straightforward content editing experience, especially when working with ACF.
  - **Custom Page Templates:** Includes a variety of pre-defined page templates (`Home`, `Blog`, `About`, etc.) for different content types.
  - **Custom Post Types:** The architecture supports custom post types (e.g., `casino`, `blog-live-post`) for structured content beyond standard posts and pages.

- **Frontend:**
  - **Bootstrap:** Utilizes the Bootstrap framework for a responsive grid and UI components.
  - **Modular JavaScript:** JS code is organized into modules and combined using `gulp-include`.
  - **Image Optimization:** Automatically optimizes images for web performance during the build process.

---

### Requirements

Before you begin, ensure you have the following installed:

- A local WordPress environment (e.g., WAAMP, MAMP, Local).
- [Node.js](https://nodejs.org/) (LTS version) and NPM.
- **Gulp CLI:** `npm install --global gulp-cli`

Required WordPress Plugins:

- [Advanced Custom Fields (ACF)](https://wordpress.org/plugins/advanced-custom-fields/)
- [Classic Editor](https://wordpress.org/plugins/classic-editor/) (Recommended)

---

### Quick Start & Installation

1.  **Clone the Repository**
    Navigate to your WordPress installation's `wp-content/themes/` directory and clone this repository.

    ```bash
    git clone <your-repo-url> bahisbey
    ```

2.  **Install Dependencies**
    Open your terminal, navigate into the theme's directory, and install the required Node.js packages.

    ```bash
    cd bahisbey
    npm install
    ```

3.  **Run Development Mode**
    This command will compile all assets, start watching for file changes, and open a new browser tab with live-reloading enabled.

    ```bash
    npm run dev
    ```

    > **Note:** You may need to update the `proxy` URL in `gulpfile.js` to match your local WordPress domain.

4.  **Build for Production**
    When you are ready to deploy, run this command to build and minify all assets for production.

    ```bash
    npm run build
    ```

5.  **Activate the Theme & Plugins**
    In your WordPress admin dashboard:
    - Go to `Appearance` -> `Themes` and activate the "bahisbey" theme.
    - Go to `Plugins` and ensure `Advanced Custom Fields` and `Classic Editor` are installed and activated.

You are now ready to start developing!
