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
*(To be provided)*

## Laravel Routing
*(To be provided)*

## Controllers
*(To be provided)*

## Blade Templating Engine
*(To be provided)*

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
<img src="./screenshots/home-page.jpg" width="900" alt="Home Page">

- ### Menu Page
<img src="./screenshots/menu-page.jpg" width="900" alt="Menu Page">

- ### Services Page
<img src="./screenshots/services-page.jpg" width="900" alt="Services Page">

- ### About Page
<img src="./screenshots/about-page.jpg" width="900" alt="About Page">

- ### Contact Page
<img src="./screenshots/contact-page.jpg" width="900" alt="Contact Page">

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
*(To be provided)*

## References
* Laravel Framework Documentation: https://laravel.com/docs
* Tailwind CSS Documentation: https://tailwindcss.com/docs
* Alpine.js Documentation: https://alpinejs.dev/
* Lucide Icons: https://lucide.dev/