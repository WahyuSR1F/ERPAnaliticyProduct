# Analytics Pro

Analytics Pro is a modern web application designed for comprehensive ERP (Enterprise Resource Planning) and advanced data analytics, built using Laravel 13, Inertia.js, and Vue 3. 

It integrates essential features like product management via Fake Store API, an automated double-entry accounting system, insightful interactive dashboards, and an integrated Decision Support System (SPK) specifically built for evaluating product performance.

## 🚀 Key Features

*   **Interactive Dashboard**
    *   Monitor financial metrics: Total Revenue, Total Expense, and Net Profit/Loss.
    *   Track Top 5 best-performing products and products needing evaluation.
    *   Visual charts for Sales trends (Line chart) and Revenue vs Expenses (Bar chart).
    *   Recent activities and SPK quick insights.
    
*   **Product Management**
    *   Integrates natively with the [Fake Store API](https://fakestoreapi.com/) for instant product sync.
    *   Dual database implementation: manages both external API products and locally created products seamlessly.
    *   Automatic duplicate detection based on `id_api`.

*   **Transaction Processing**
    *   Draft and Post transaction statuses. Adding a `sale` or `expense` transaction supports multi-item selections.
    *   Real-time subtotal and grand total calculation.
    
*   **Automated Double-Entry Accounting System**
    *   Default Chart of Accounts (`Cash`, `Sales Revenue`, `Cost of Goods Sold`, `Operating Expense`).
    *   Posting a transaction automatically generates balancing debit and credit double-entry journals.
    *   Automatic calculation of account running balances.
    *   Dynamic **Profit & Loss** report generation with date range filtering.

*   **Decision Support System (SPK)**
    *   Evaluates product performance using the **Simple Additive Weighting (SAW)** scoring algorithm.
    *   *Formula used:* `Score = (0.5 × QTY_norm) + (0.3 × Revenue_norm) + (0.2 × Frequency_norm)`
    *   **Advantages of this SPK:**
        *   Provides objective, data-driven ranking rather than subjective opinions.
        *   Considers multiple dimensions (Volume sold, Value gained, Frequency of purchase) to avoid biases towards cheap items (high volume, low value) or expensive items (low volume, high value).
        *   Automatically generates business recommendations (e.g., "Re-stock this item", "Consider running a promo").

*   **Authentication & Role Management**
    *   Built using lightweight Laravel Breeze authentication patterns.
    *   Stunning modern landing page, login, and registration screens.

## 💻 Tech Stack

*   **Backend Developer:** Laravel 13, PHP 8.3+
*   **Frontend Developer:** Vue 3, Inertia.js, TypeScript
*   **Styling & UI:** Tailwind CSS v4, Shadcn-vue, Lucide Icons
*   **Charts:** Chart.js with vue-chartjs

## 📦 Installation & Setup

1. **Clone & Install Dependencies**
    ```bash
    composer install
    npm install
    ```

2. **Configure Environment**
    Copy `.env.example` to `.env`. Configure your local database connection.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3. **Database Migration & Seeding**
    Ensure to migrate and seed the dummy data which includes the default Chart of Accounts and dummy transactions.
    ```bash
    php artisan migrate:fresh --seed
    ```

4. **Run Application**
    Start both the backend server and frontend development server simultaneously.
    ```bash
    # Term 1: Run the Laravel backend
    php artisan serve
    
    # Term 2: Run Vite Dev Server
    npm run dev
    ```

5. Access `http://localhost:8000` on your browser. Use the provided login in the seeder, or register a new account.

*Built with ❤️ for modern businesses aiming to scale.*
