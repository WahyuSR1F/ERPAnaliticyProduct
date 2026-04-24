export type Product = {
    id: number;
    id_api: number | null;
    name: string;
    price: number;
    category: string | null;
    description: string | null;
    image: string | null;
    created_at: string;
    updated_at: string;
};

export type Transaction = {
    id: number;
    code: string;
    type: 'sale' | 'expense';
    date: string;
    total: number;
    description: string | null;
    status: 'draft' | 'posted';
    user_id: number;
    user?: User;
    items?: TransactionItem[];
    journal?: Journal;
    created_at: string;
    updated_at: string;
};

export type TransactionItem = {
    id: number;
    transaction_id: number;
    product_id: number;
    qty: number;
    price: number;
    subtotal: number;
    product?: Product;
};

export type ChartOfAccount = {
    id: number;
    code: string;
    name: string;
    type: 'asset' | 'revenue' | 'expense';
    balance?: number;
};

export type Journal = {
    id: number;
    transaction_id: number;
    date: string;
    description: string | null;
    transaction?: Transaction;
    details?: JournalDetail[];
};

export type JournalDetail = {
    id: number;
    journal_id: number;
    account_id: number;
    debit: number;
    credit: number;
    account?: ChartOfAccount;
};

export type SpkRanking = {
    rank: number;
    product_id: number;
    product_name: string;
    category: string | null;
    image: string | null;
    total_qty: number;
    total_revenue: number;
    frequency: number;
    qty_norm: number;
    revenue_norm: number;
    freq_norm: number;
    score: number;
};

export type SpkRecommendation = {
    type: 'success' | 'warning';
    product: string;
    message: string;
};

export type FinancialSummary = {
    total_revenue: number;
    total_expense: number;
    profit_loss: number;
};

export type ProfitLossReport = {
    revenue: number;
    expense: number;
    profit: number;
    start_date: string | null;
    end_date: string | null;
};

export type SalesChartData = {
    date: string;
    total: number;
};

export type RevenueExpenseChart = {
    month: string;
    revenue: number;
    expense: number;
};

export type TopProduct = {
    id: number;
    name: string;
    image: string | null;
    total_qty: number;
    total_revenue: number;
};

export type PaginatedData<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: PaginationLink[];
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

import type { User } from './auth';
export type { User };
