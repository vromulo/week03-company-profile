# Solara Coffee & Roastery - Company Profile Website

## Introduction 

### What is a Company Profile Website?
A company profile website is a digital storefront designed to introduce a brand to the public. It serves as a centralized hub where visitors can learn about the company's identity, history, team, products or services, and core values. 

### Why businesses need one?
Businesses need a company profile website to establish credibility and professionalism in the digital space. It acts as an always-accessible portfolio that builds trust with potential customers, showcases offerings, expands market reach beyond physical locations, and provides a direct channel for customer inquiries and bookings.

### Purpose of the project:
The purpose of this project is to build a modern, responsive, and approachable online presence for Solara Coffee & Roastery, a fictional local Philippine specialty coffee shop. The website is designed to reflect the brand's warm and welcoming personality, allowing customers to easily explore the café's menu, learn about their locally sourced beans, book private events, and connect with the community.

> **Disclaimer:** Solara Coffee & Roastery is a fictional brand created for educational and portfolio purposes. This project is not affiliated with a real business.

## Objectives
* Develop a fully responsive, multi-page web application featuring Home, Menu, Services, About, and Contact pages.
* Implement a modern and warm user interface using Tailwind CSS and Alpine.js.
* Structure a clean and reusable frontend architecture using Laravel Blade components.

## MVC Architecture
**MVC** (Model-View-Controller) is a way of organizing a software application into three parts: **Model** handles the data and logic, **View** is what the user sees and interacts with, and **Controller** connects the two by handling the user's requests. **Laravel** uses MVC because it makes the application more organized and easier to manage, especially when the project becomes bigger. The main advantages of MVC are that it keeps the code separated and organized, makes it easier to find and fix problems, allows parts of the application to be reused, and makes it easier for developers to work on different parts of the system without affecting everything else.

<img src="./images/mvc-architecture-diagram.png" width="500" style="display: block; margin-left: auto; margin-right: auto; width: 50%" alt="MVC Architecture Diagram">

## Laravel Routing
**Routing** is the process of telling Laravel what to do when a user visits a specific URL. In my project, for example, when the user visits `/about`, Laravel knows that it shold use the `about`  method from the `Company Controller`.

**Named Routes** are routes that are given a name so they can be easily referred to in other parts of the application instead of repeatedly using the URL. For example, I used `->name('about')` for my About page, hence I can refer to that route using its name.

**GET Requests** are used when the user wants to access or view a page. In my project, I used `Route::get()` for pages such as Home, About, Services, Menu, and Contact because these routes are mainly used to display those pages.

**Route Definitions** are the actual instructions that define how Laravel should handle a request. For example, `Route::get('/about', [CompanyController::class, 'about'])->name('about');` means that when someone sends a GET request to `/about`, Laravel will call the `about` method in `CompanyController` and give the route the name `about`.

<img src="./images/screenshots/routes-definition.jpg" width="500" style="display: block; margin-left: auto; margin-right: auto; width: 50%" alt="Routes Definition">

## Controllers
- **Purpose of Contollers** - Controllers are used to handle the requests from the user and decide what should happen next. In my Laravel project, the routes connect to specific controller methods, such as the `home` method in `CompanyController`, which then handles what should be displayed on the Home page.

- **Benefits of Controllers** - Controllers help keep the application organized by separating the logic from the routes and views. Instead of putting everything inside the route, I can place the logic in a controller, making the code easier to read, manage, and update, especially when the project becomes bigger.

- **Controller Methods** - Controller methods are the functions inside a controller that handle specific actions or requests. For example, my `CompanyController` has methods such as `home()`, `about()`, `services()`, `menu()`, and `contact()`, which are connected to their corresponding routes and are responsible for handling those pages.

<img src="./images/screenshots/controller.jpg" width="500" style="display: block; margin-left: auto; margin-right: auto; width: 50%" alt="Routes Definition">

## Blade Templating Engine
**Blade Layouts** are used to create a common structure for multiple pages, such as having the same navigation bar, footer, or overall design without having to write the same code repeatedly. **Blade Components** are reusable parts of a page that can be used whenever needed, such as buttons, navigation bars, or cards. `@extends` is used when a Blade file wants to use the structure of another Blade layout. `@section` is used to provide the specific content that will be placed inside a section of the layout. `@yield` works as a placeholder in the main layout where the content from @section will be displayed. `@include` is used to insert another Blade file into the current page, which is useful for smaller reusable parts such as a navbar or footer.

### Blade Layout
<img src="./images/screenshots/blade-layout.jpg" width="500" style="display: block; margin-left: auto; margin-right: auto; width: 50%" alt="Blade Layout">

### Blade Templates
<img src="./images/screenshots/blade-templates.jpg" width="500" style="display: block; margin-left: auto; margin-right: auto; width: 50%" alt="Blade Layout">

## Laravel Folder Structure

**app/**
This directory contains the core code of the application. It houses the backend logic, including the application's Models (e.g., `User.php`) and Controllers (e.g., `CompanyController.php`, `ContactController.php`).

**routes/**
This folder stores all the route definitions for the application. It dictates how the application responds to client requests, mapping specific URLs to their respective controllers or views (e.g., `web.php` for web interface routes).

**resources/**
This directory houses all the uncompiled assets and frontend files. It includes the application's CSS and JavaScript files, as well as the Laravel Blade templates that structure the visible web pages.

**public/**
This is the document root for the web server. It contains the compiled assets (CSS and JS), public-facing images, the `favicon.ico`, and the `index.php` file, which acts as the entry point for all requests entering the application.

**bootstrap/**
This folder contains the files responsible for bootstrapping the Laravel framework and configuring auto-loading. The `app.php` file within this directory initializes the application to handle incoming requests.

**config/**
This directory holds all of the application's configuration files, allowing developers to configure various aspects of the application such as database connections, mail servers, and third-party services.

## Screenshots
- ### Home Page
<img src="./images/screenshots/home-page.jpg" width="900" alt="Home Page">

- ### Menu Page
<img src="./images/screenshots/menu-page.jpg" width="900" alt="Menu Page">

- ### Services Page
<img src="./images/screenshots/services-page.jpg" width="900" alt="Services Page">

- ### About Page
<img src="./images/screenshots/about-page.jpg" width="900" alt="About Page">

- ### Contact Page
<img src="./images/screenshots/contact-page.jpg" width="900" alt="Contact Page">

## Problems Encountered

**Challenge 1: Carousel Responsiveness and Interaction**
Creating the 5-card testimonial carousel presented a challenge in balancing visual design with interactivity. The requirement dictated that the center card must always be larger and featured, while the side cards needed to be smaller. Ensuring this visual hierarchy updated seamlessly while supporting both click navigation and mobile touch-swipe gestures was complex.

**Challenge 2: Sticky Navigation Conflicts**
On the Menu page, implementing a sticky category navigation sidebar caused an overlap issue. When a user clicked a category link, the browser would scroll the section perfectly to the top of the viewport, resulting in the sticky top navigation bar visually covering the section's heading.

**Challenge 3: Asset Management with Tailwind v4**
Integrating the newly released Tailwind CSS v4 via Vite required a shift from the traditional configuration methods. Setting up the custom Solara brand colors (e.g., solara-cream, solara-espresso) and custom fonts (Cormorant Garamond) without the legacy `tailwind.config.js` file posed a structural challenge during initial environment setup.

## Solutions

**Solution 1: Carousel Responsiveness and Interaction**
This was resolved by leveraging Alpine.js to track the `currentIndex` state and calculate dynamic offsets for each card. Tailwind CSS utility classes were bound to these offsets using Alpine's `:class` directive, smoothly applying scaling (`scale-105` vs `scale-90`) and opacity changes. Touch support was added by tracking `@touchstart` and `@touchend` screen coordinates to trigger the next or previous functions natively.

**Solution 2: Sticky Navigation Conflicts**
The layout conflict was solved using modern CSS rather than JavaScript. The `scroll-smooth` class was applied to the global HTML tag to handle the smooth gliding effect. To fix the overlap, Tailwind's `scroll-mt-*` (scroll margin-top) utility classes were added to each target section's wrapper, forcing the browser to stop scrolling slightly above the element and leaving room for the sticky header.

**Solution 3: Asset Management with Tailwind v4**
Instead of a separate configuration file, the custom brand colors and font families were mapped directly inside the `resources/css/app.css` file using Tailwind v4's new `@theme` directive. The Laravel Vite plugin was then configured to compile these assets efficiently, ensuring hot-module replacement worked smoothly during local development.

## Reflection
Through this project, I learned that **MVC (Model-View-Controller)** is a way of organizing an application by separating its different responsibilities. The Model handles the data and logic, the View handles what the user sees, and the Controller handles the requests and connects the different parts together. In my Laravel project, I was able to see how these parts work together through my `CompanyController`, Blade templates, and routes. I also learned that MVC is not only about organizing folders, but also about making the application easier to understand, maintain, and expand.

Separation of concerns is important because it prevents different parts of the application from becoming mixed together. For example, I placed my route definitions inside `web.php`, while the actions for my pages are handled by `CompanyController`, and the actual page designs are handled by Blade templates. This makes the code easier to read and manage because I know where I should look when I need to make a change. It also makes it easier to find and fix problems without affecting unrelated parts of the application.

I also learned how routes, controllers, and views work together to display a page. The route first receives the user's request and determines what should happen. It then connects the request to a specific method in the controller. For example, when a user visits `/about`, the route calls the `about` method in my `CompanyController`. The controller then handles the request and determines what should be displayed, while the Blade view provides the actual page that the user sees. This creates a clear flow from the user's request to the final webpage.

Finally, I think this architecture can be useful for larger enterprise applications because bigger systems usually have much more code, features, and developers working on them. Having separate responsibilities makes it easier for different developers to work on specific parts of the system without affecting everything else. Reusable Blade layouts and components can also reduce repeated code, while controllers and routes keep the application's structure organized. Overall, this project helped me understand why Laravel uses MVC and how this structure can make a simple website like Solara Coffee & Roastery easier to maintain and potentially scale into a much larger application.

## References
* Laravel Framework Documentation: https://laravel.com/docs
* Tailwind CSS Documentation: https://tailwindcss.com/docs
* Alpine.js Documentation: https://alpinejs.dev/
* Lucide Icons: https://lucide.dev/