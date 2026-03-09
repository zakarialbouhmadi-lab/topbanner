# Top Banner - PrestaShop Module
![PrestaShop](https://img.shields.io/badge/PrestaShop-8-blue)

## Overview

**Top Banner** is a lightweight, high-visibility announcement module for PrestaShop. It allows store administrators to display a customizable notification bar at the very top of the storefront. It is an ideal tool for highlighting flash sales, free shipping thresholds, or important store updates.

<img width="1303" height="344" alt="image" src="https://github.com/user-attachments/assets/905532e3-15da-441a-a18a-41b07c741b56" />


## Technical Stack

**PrestaShop Compatibility:** Designed for PrestaShop 1.7.x and 8.x.

 
**Hooks:** Utilizes `displayAfterBodyOpeningTag` to ensure the banner is the first element rendered in the `<body>`.

 
**Configuration:** Built with a `HelperForm` for a native-feeling Back Office experience.



## Key Features
 
**Quick Toggle:** Easily enable or disable the banner without losing your saved settings.

 
**Full Color Control:** Integrated color pickers for both the background and text to match your store’s branding.

 
**Clean Uninstallation:** The module includes a cleanup routine that removes all database configuration keys upon uninstallation to keep your `ps_configuration` table tidy.



---

## Installation

1. Upload the `topbanner` folder to your `/modules/` directory.
2. In your Back Office, go to **Modules > Module Manager**.
3. Search for "Top Banner" and click **Install**.



---

## Configuration & Usage

Once installed, navigate to the module configuration page to set up your announcement.

### Settings Fields:

**Enable Banner:** Turn the display on or off.


**Banner Text:** Enter the message you wish to display to your customers.


**Background Color:** Select the fill color for the banner bar.

 
**Text Color:** Select the color for the announcement font.


<img width="1698" height="662" alt="image" src="https://github.com/user-attachments/assets/b7ec5cd8-5a85-4539-92c2-9527342aac45" />

---

## Technical Details

### Logic & Security
 
**Hook Implementation:** The module hooks into `displayAfterBodyOpeningTag`. It first checks if the banner is enabled and if the text is not empty before rendering any HTML.

 
**Data Handling:** All user-submitted text is passed through `htmlspecialchars()` before output to prevent XSS vulnerabilities.

 
**Default Fallbacks:** If no colors are selected, the module defaults to a high-contrast Black background (`#000000`) and White text (`#ffffff`).


### CSS Styling

The banner is rendered within a `<div>` with the class `.home-top-banner`. You can further customize the appearance (padding, font size, or stickiness) by adding styles to your theme's `custom.css` targeting this class.

---
