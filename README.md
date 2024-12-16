
# ERP System

This is a comprehensive ERP (Enterprise Resource Planning) system developed to streamline business processes within a clinic environment. It includes modules for managing appointments, services, client information, and more. This system was built using Laravel and Livewire, and it is optimized for ease of use, data management, and scalability.

## Features

- **Client Records**: Store and update client information securely.
- **Revenue and Expenses Tracking**: Calculate daily finances with automated balance calculations.
- **Invoice Generation**: Generate invoices based on selected services and products.
- **Settings Management**: Customize clinic information, starting balances, and currency preferences.
- **Multi-language Support**: Localized for both English and Arabic (RTL).
- **Responsive UI**: Optimized for various devices with a Bootstrap 4-based design.

## Technologies Used

- **Backend**: Laravel, PHP
- **Frontend**: Blade Templates, Bootstrap 4
- **Database**: MySQL (phpMyAdmin for management)
- **Real-Time Updates**: Livewire for dynamic content updates

## Getting Started

### Prerequisites

- PHP >= 7.4
- Composer
- MySQL or another database supported by Laravel

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/JellyFish0xh/FrenchCenterManagemtSystem.git
   cd FrenchCenterManagemtSystem
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Set up your `.env` file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations and seed the database:
   ```bash
   php artisan migrate --seed
   ```

5. Serve the application:
   ```bash
   php artisan serve
   ```

### Usage

1. Navigate to `http://localhost:8000` (or your specified IP address).
2. Register or log in to start managing appointments, clients, services, and more.

## Developers

- [Yousef Morad](https://www.facebook.com/mrjellyfish0/)
- [Heba Asker](https://www.facebook.com/heba.tasker)

## Contributing

Feel free to open issues or submit pull requests with improvements or bug fixes. Contributions are always welcome!

## License

This project is open-source and available under the [MIT License](LICENSE).

---

*Thank you for using our ERP system!*
