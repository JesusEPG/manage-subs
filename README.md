# Subscription Tracker

A modern web application to track and manage different types of subscriptions and payments, built with Laravel, Vue.js, Inertia.js, and Vuetify.

## 🎯 Features

### Core Functionality
- **Credit-Based Services**: Track services like tennis classes, therapy sessions where you pay for a specific number of credits
- **Time-Based Subscriptions**: Manage memberships with start/end dates like gym memberships, streaming services
- **Payment Tracking**: Record all payments with dates, amounts, methods, and notes
- **Usage Logging**: Track when you use credits from your services
- **Dashboard Overview**: Get a quick view of all active subscriptions and recent activity

### Service Management
- Organize services into custom categories (Fitness, Health, Education, etc.)
- Track service providers and contact information
- Monitor remaining credits and expiration dates
- Set optional expiration dates for credit-based services

### Analytics & Insights
- View payment history and spending patterns
- Track usage frequency and efficiency
- Get alerts for expiring subscriptions or low credits
- Monthly and yearly spending summaries

## 🛠 Tech Stack

- **Backend**: Laravel 10+ (PHP 8.1+)
- **Frontend**: Vue.js 3 with Composition API
- **Bridge**: Inertia.js for seamless SPA experience
- **UI Framework**: Vuetify 3 for Material Design components
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze with Inertia
- **Build Tool**: Vite
- **Styling**: Vuetify + custom CSS

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js 16+ and npm
- MySQL 8.0+ or MariaDB 10.3+
- Git

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/subscription-tracker.git
cd subscription-tracker
```

### 2. Install Backend Dependencies
```bash
composer install
```

### 3. Install Frontend Dependencies
```bash
npm install
```

### 4. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Database Configuration
Edit your `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=subscription_tracker
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Create the database:
```bash
# Create database (adjust for your MySQL setup)
mysql -u root -p
CREATE DATABASE subscription_tracker;
exit
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Build Assets
```bash
# For development
npm run dev

# For production
npm run build
```

### 8. Start Development Server
```bash
# Start Laravel server
php artisan serve

# In another terminal, start Vite (for development)
npm run dev
```

Visit `http://localhost:8000` to access the application.

## 📖 Usage Guide

### Getting Started
1. **Register/Login**: Create an account or login to access your dashboard
2. **Create Categories**: Organize your services (e.g., "Fitness", "Health", "Education")
3. **Add Services**: Create services like "Tennis Classes" or "Gym Membership"
4. **Record Payments**: Add payments and specify the subscription details
5. **Track Usage**: Log when you use credits or access time-based services

### Example Workflow

#### Credit-Based Service (Tennis Classes)
1. Create category: "Fitness" 
2. Add service: "Tennis Classes" at "City Sports Club"
3. Record payment: $400 for 8 classes, expires in 6 months
4. Use credits: Log each time you take a class
5. Monitor: See remaining credits (5/8) on dashboard

#### Time-Based Service (Gym Membership)
1. Create category: "Fitness"
2. Add service: "Gym Membership" at "FitLife Gym"
3. Record payment: $50 for February 2024 membership
4. Monitor: See active until date on dashboard

## 🗄 Database Schema

### Core Tables
- `users` - User accounts and authentication
- `categories` - Service categories (Fitness, Health, etc.)
- `services` - Individual services (Tennis Classes, Gym, etc.)
- `payments` - Payment records with amounts and dates
- `credit_subscriptions` - Credit-based subscription details
- `time_subscriptions` - Time-based subscription periods
- `usage_logs` - Credit usage tracking

### Key Relationships
- Users have many Categories and Services
- Services belong to Categories and have many Payments
- Payments create either Credit or Time Subscriptions
- Credit Subscriptions track Usage Logs

## 🔧 Development

### Project Structure
```
subscription-tracker/
├── app/
│   ├── Http/Controllers/     # API and web controllers
│   ├── Models/              # Eloquent models
│   └── Policies/           # Authorization policies
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   ├── js/
│   │   ├── Components/    # Vue components
│   │   ├── Pages/        # Inertia pages
│   │   └── app.js       # Main JS entry point
│   └── views/           # Blade templates
├── routes/
│   └── web.php         # Web routes
└── tests/             # PHPUnit tests
```

### Available Commands
```bash
# Laravel commands
php artisan migrate          # Run migrations
php artisan migrate:refresh  # Reset and re-run migrations
php artisan tinker          # Interactive shell
php artisan serve           # Start development server

# Frontend commands
npm run dev                 # Start Vite development server
npm run build              # Build for production
npm run preview            # Preview production build

# Testing
php artisan test           # Run PHPUnit tests
npm run test              # Run frontend tests
```

### Code Style
- Follow PSR-12 coding standards for PHP
- Use Vue 3 Composition API consistently
- Implement proper TypeScript types (when applicable)
- Write descriptive commit messages

## 🧪 Testing

### Backend Testing
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ServiceTest.php

# Run with coverage
php artisan test --coverage
```

### Frontend Testing
```bash
# Run Vue component tests
npm run test

# Run with watch mode
npm run test:watch
```

## 📊 API Endpoints

### Authentication
- `GET /login` - Login page
- `POST /login` - Authenticate user
- `POST /logout` - Logout user
- `GET /register` - Registration page
- `POST /register` - Create new user

### Dashboard
- `GET /dashboard` - Main dashboard with overview

### Categories
- `GET /categories` - List user categories
- `POST /categories` - Create new category
- `PUT /categories/{id}` - Update category
- `DELETE /categories/{id}` - Delete category

### Services
- `GET /services` - List user services
- `POST /services` - Create new service
- `PUT /services/{id}` - Update service
- `DELETE /services/{id}` - Delete service

### Payments
- `GET /payments` - List payments with pagination
- `POST /payments` - Create payment and subscription
- `PUT /payments/{id}` - Update payment
- `DELETE /payments/{id}` - Delete payment

### Usage
- `POST /services/{id}/use` - Log credit usage

## 🔒 Security

- CSRF protection on all forms
- User isolation (users only see their own data)
- Input validation and sanitization
- Authorization policies for all resources
- Secure password hashing with bcrypt

## 🚀 Deployment

### Production Setup
1. Set up production server (Linux/Apache/Nginx)
2. Configure environment variables
3. Install dependencies with `--no-dev` flag
4. Build production assets
5. Set up database and run migrations
6. Configure web server and SSL
7. Set up automated backups

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-email-password
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Write tests for new features
- Follow existing code style
- Update documentation as needed
- Ensure all tests pass before submitting PR

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🐛 Issues & Support

- **Bug Reports**: [Create an issue](https://github.com/your-username/subscription-tracker/issues)
- **Feature Requests**: [Start a discussion](https://github.com/your-username/subscription-tracker/discussions)
- **Questions**: Check existing issues or create a new one

## 🎯 Roadmap

### Version 1.0 (Current)
- [x] Basic subscription tracking
- [x] Payment management
- [x] Usage logging
- [x] Dashboard overview

### Version 1.1 (Planned)
- [ ] Email notifications for expiring subscriptions
- [ ] Data export (CSV, PDF)
- [ ] Mobile-responsive improvements
- [ ] Advanced analytics and charts

### Version 1.2 (Future)
- [ ] Mobile app (React Native)
- [ ] API for third-party integrations
- [ ] Subscription sharing (family accounts)
- [ ] Automated payment reminders

## 💡 Examples

### Sample Data Structure

**Categories:**
- Fitness (Tennis, Gym, Yoga)
- Health (Psychology, Massage, Dental)
- Education (Language Classes, Online Courses)

**Services:**
- Tennis Classes at City Sports Club (8 credits, $400)
- Psychology Sessions at Dr. Smith Clinic (8 sessions, $800)
- Gym Membership at FitLife Gym (Monthly, $50)

**Usage Tracking:**
- Tennis: Used 3/8 classes, 5 remaining
- Psychology: Used 3/8 sessions, 5 remaining  
- Gym: Active until Feb 29, 2024

---

Made with ❤️ using Laravel, Vue.js, and Inertia.js
