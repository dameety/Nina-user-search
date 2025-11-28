# Nina Care - User Search

This guide explains how to set up and run the this App locally using Laravel Sail.
## Prerequisites

Before starting, make sure you have:

- [Docker](https://www.docker.com/get-started) installed and running
- No other services using ports **80**, **3306**, or **6379** (Laravel Sail uses these)
- PHP 8.2 or later

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone git@github.com:dameety/Nina-search.git
cd nina-search
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Start Docker Services

```bash
# Start sail 
./vendor/bin/sail up -d or sail up -d
```

### 6. Run Migrations

```bash
sail artisan migrate
```

### 7. Seed Database 

This will create 1,000,000 users with addresses 

```bash
# Run the seeder (creates users and queues indexing jobs)
sail artisan db:seed --class=UserSeeder

# Process the indexing queue
sail artisan queue:work

# Import the data into typesense
sail artisan scout:import "App\Models\User"
```

**Note**: The seeder creates users in batches of 5,000.

### 8. Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## 🎯 Usage

### Access the Application

Visit `http://localhost` in your browser.

Ensure the queue is running while using the app so that changes to the users data can synced with typesense.
