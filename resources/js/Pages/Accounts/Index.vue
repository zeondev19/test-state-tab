<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">Accounts</h1>
        <p class="page-subtitle">Manage your bank accounts and track balances.</p>
      </div>

      <div class="grid grid-3">
        <div 
          v-for="account in accounts" 
          :key="account.id"
          class="account-card"
          @click="openAccountDetail(account)"
        >
          <div class="account-card-header">
            <div class="account-card-icon">{{ getAccountIcon(account.type) }}</div>
            <span class="badge" :class="account.is_active ? 'badge-success' : 'badge-warning'">
              {{ account.is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
          
          <div class="account-card-body">
            <h3 class="account-card-name">{{ account.name }}</h3>
            <p class="account-card-bank">{{ account.bank_name }}</p>
            <p class="account-card-number">{{ maskAccountNumber(account.account_number) }}</p>
          </div>

          <div class="account-card-footer">
            <div class="account-card-balance" :class="account.balance >= 0 ? 'positive' : 'negative'">
              {{ formatCurrency(account.balance) }}
            </div>
            <div class="account-card-meta">
              {{ account.transactions_count }} transactions
            </div>
          </div>
        </div>
      </div>
  </div>
</template>

<script setup>
import { inject } from 'vue'

const props = defineProps({
  accounts: Array,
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

const maskAccountNumber = (number) => {
  if (!number) return '••••'
  return '••••' + number.slice(-4)
}

const openAccountDetail = (account) => {
  tabManager?.addTab({
    id: `account-${account.id}`,
    title: account.name,
    icon: 'bank',
    route: `/accounts/${account.id}`,
    routeName: 'accounts.show',
    params: { id: account.id },
    component: 'Accounts/Show',
    closable: true,
  })
}
</script>

<style scoped>
.account-card {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: var(--radius-lg);
  padding: 1.25rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.account-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
  border-color: var(--primary-color);
}

.account-card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.account-card-icon {
  font-size: 2rem;
}

.account-card-body {
  margin-bottom: 1rem;
}

.account-card-name {
  font-size: 1.125rem;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 0.25rem;
}

.account-card-bank {
  font-size: 0.875rem;
  color: var(--text-secondary);
  margin-bottom: 0.25rem;
}

.account-card-number {
  font-size: 0.8rem;
  color: var(--text-tertiary);
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
}

.account-card-footer {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  padding-top: 1rem;
  border-top: 1px solid var(--border-color);
}

.account-card-balance {
  font-size: 1.25rem;
  font-weight: 700;
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
}

.account-card-balance.positive {
  color: var(--success-color);
}

.account-card-balance.negative {
  color: var(--danger-color);
}

.account-card-meta {
  font-size: 0.75rem;
  color: var(--text-tertiary);
}
</style>
