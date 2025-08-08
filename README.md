# Finance Dashboard

A Laravel application that displays real-time stock data using the Yahoo Finance API.

## Installation

Follow these steps to set up the project:

### 1. Clone the repository

```bash
git clone <repository-url>
cd take-home-task-vedrana-tozija
```

### 2. Environment Configuration

Copy the `.env.example` file to `.env` and configure the Yahoo Finance API:

```bash
cp .env.example .env
```

Add the following values to your `.env` file:

```env
YH_FINANCE_API_KEY=your_yahoo_finance_api_key_here
YH_FINANCE_BASE_URL=your_yahoo_finance_base_url_here
```

### 3. Install Dependencies

Install PHP dependencies using Composer:

```bash
composer update
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

### 6. Access the Dashboard

Visit the dashboard route to check the current stock data values:

```
http://localhost:8000/dashboard
```

## Features

- Real-time stock data display
- Interactive refresh button with spinning animation
- Error handling for API failures
- Responsive design with Tailwind CSS

## API Endpoints

- `GET /api/get-stock-values` - Retrieves current stock values from Yahoo Finance API

## Testing

Run the test suite:

```bash
php artisan test
```

## Original Assignment

Please find all necessary instructions for the assignment [on this link](https://docs.google.com/document/d/11kSoWIm1r9CY15eWwz7Um-m32WKx6o62mS8DolWfTlE/edit?tab=t.0#heading=h.3ek9c6w18wz7)