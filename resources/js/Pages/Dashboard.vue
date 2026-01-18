<template>
  <div class="dashboard fade-in">
      <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Welcome back! Here's your financial overview.</p>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-4" style="margin-bottom: 1.5rem;">
        <div class="stat-card">
          <div class="stat-label">Total Balance</div>
          <div class="stat-value">{{ formatCurrency(stats.totalBalance) }}</div>
          <div class="stat-change positive">
            <span>↑</span>
            <span>Active accounts: {{ accounts.length }}</span>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-label">Income (This Month)</div>
          <div class="stat-value amount positive">{{ formatCurrency(stats.totalIncome) }}</div>
          <div class="stat-change positive">
            <span>↑</span>
            <span>Credits received</span>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-label">Expenses (This Month)</div>
          <div class="stat-value amount negative">{{ formatCurrency(stats.totalExpense) }}</div>
          <div class="stat-change negative">
            <span>↓</span>
            <span>Debits made</span>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-label">Net Flow</div>
          <div class="stat-value" :class="stats.netFlow >= 0 ? 'amount positive' : 'amount negative'">
            {{ formatCurrency(stats.netFlow) }}
          </div>
          <div class="stat-change" :class="stats.netFlow >= 0 ? 'positive' : 'negative'">
            <span>{{ stats.netFlow >= 0 ? '↑' : '↓' }}</span>
            <span>{{ stats.netFlow >= 0 ? 'Surplus' : 'Deficit' }}</span>
          </div>
        </div>
      </div>

      <div class="grid grid-2">
        <!-- Recent Transactions -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Recent Transactions</h3>
            <button class="btn btn-secondary" @click="openTransactions">View All</button>
          </div>
          <div class="table-container" style="border: none;">
            <table>
              <thead>
                <tr>
                  <th>Description</th>
                  <th>Category</th>
                  <th>Amount</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="tx in recentTransactions" :key="tx.id">
                  <td>{{ tx.description }}</td>
                  <td>
                    <span 
                      class="category-dot" 
                      :style="{ backgroundColor: tx.category?.color }"
                    ></span>
                    {{ tx.category?.name }}
                  </td>
                  <td :class="tx.type === 'credit' ? 'amount positive' : 'amount negative'">
                    {{ tx.type === 'credit' ? '+' : '-' }} {{ formatCurrency(tx.amount) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Accounts Overview -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Accounts</h3>
            <button class="btn btn-secondary" @click="openAccounts">View All</button>
          </div>
          <div class="accounts-list">
            <div 
              v-for="account in accounts" 
              :key="account.id"
              class="account-item"
            >
              <div class="account-info">
                <div class="account-icon">{{ getAccountIcon(account.type) }}</div>
                <div>
                  <div class="account-name">{{ account.name }}</div>
                  <div class="account-type">{{ account.type }} • {{ account.bank_name }}</div>
                </div>
              </div>
              <div class="account-balance" :class="account.balance >= 0 ? 'positive' : 'negative'">
                {{ formatCurrency(account.balance) }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Expense by Category -->
      <div class="card" style="margin-top: 1.5rem;" v-if="expensesByCategory.length > 0">
        <div class="card-header">
          <h3 class="card-title">Expenses by Category (This Month)</h3>
        </div>
        <div class="category-bars">
          <div 
            v-for="cat in expensesByCategory" 
            :key="cat.id"
            class="category-bar-item"
          >
            <div class="category-bar-header">
              <span>
                <span class="category-dot" :style="{ backgroundColor: cat.color }"></span>
                {{ cat.name }}
              </span>
              <span class="amount">{{ formatCurrency(cat.transactions_sum_amount || 0) }}</span>
            </div>
            <div class="category-bar-track">
              <div 
                class="category-bar-fill" 
                :style="{ 
                  width: getPercentage(cat.transactions_sum_amount) + '%',
                  backgroundColor: cat.color 
                }"
              ></div>
            </div>
          </div>
        </div>
      </div>
  </div>
</template>

<script setup>
import { inject } from 'vue'

const props = defineProps({
  stats: Object,
  accounts: Array,
  recentTransactions: Array,
  expensesByCategory: Array,
})

const tabManager = inject('tabManager')

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value || 0)
}

const getAccountIcon = (type) => {
  const icons = {
    checking: '🏦',
    savings: '💰',
    credit: '💳',
    investment: '📈',
  }
  return icons[type] || '🏦'
}

const getPercentage = (amount) => {
  const max = Math.max(...(props.expensesByCategory?.map(c => c.transactions_sum_amount || 0) || [1]))
  return ((amount || 0) / max) * 100
}

const openTransactions = () => {
  tabManager?.addTab({
    id: 'transactions',
    title: 'Transactions',
    icon: 'credit-card',
    route: '/transactions',
    routeName: 'transactions.index',
    component: 'Transactions/Index',
    closable: true,
  })
}

const openAccounts = () => {
  tabManager?.addTab({
    id: 'accounts',
    title: 'Accounts',
    icon: 'bank',
    route: '/accounts',
    routeName: 'accounts.index',
    component: 'Accounts/Index',
    closable: true,
  })
}
</script>

<style scoped>
.accounts-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.account-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.875rem;
  background: var(--hover-bg);
  border-radius: var(--radius-md);
  transition: background 0.2s ease;
}

.account-item:hover {
  background: var(--active-bg);
}

.account-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.account-icon {
  font-size: 1.5rem;
}

.account-name {
  font-weight: 600;
  color: var(--text-primary);
}

.account-type {
  font-size: 0.8rem;
  color: var(--text-tertiary);
  text-transform: capitalize;
}

.account-balance {
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
  font-weight: 600;
}

.account-balance.positive {
  color: var(--success-color);
}

.account-balance.negative {
  color: var(--danger-color);
}

.category-bars {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.category-bar-item {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.category-bar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.875rem;
}

.category-bar-track {
  height: 8px;
  background: var(--bg-tertiary);
  border-radius: 4px;
  overflow: hidden;
}

.category-bar-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.5s ease;
}
</style>
