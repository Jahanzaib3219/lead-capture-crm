# Lead Capture & CRM Integration Plugin

A custom WordPress plugin that captures leads from a contact form and sends them to a CRM via REST API.

## Features
- Shortcode `[lead_capture_form]` to display a lead capture form.
- Stores lead data in WordPress database (`wp_leads` table).
- Sends lead data to a CRM REST API with authentication.
- Built with OOP for maintainability.

## Installation
1. Download or clone this repository.
2. Upload the `lead-capture-crm` folder to your `wp-content/plugins/` directory.
3. Activate the plugin in **WordPress Admin > Plugins**.
4. Add the shortcode `[lead_capture_form]` to any page or post.

## Configuration
- Update the CRM API endpoint and API key inside `lead-capture-crm.php`:

```php
private $api_url = "https://example-crm.com/api/leads"; 
private $api_key = "YOUR_API_KEY"; 
