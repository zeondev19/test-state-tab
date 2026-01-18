<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">{{ account.name }}</h1>
        <p class="page-subtitle">{{ account.bank_name }} • {{ account.type }}</p>
      </div>

      <!-- Account Summary -->
      <div class="account-summary">
        <div class="summary-balance">
          <span class="label">Current Balance</span>
          <span class="value" :class="account.balance >= 0 ? 'positive' : 'negative'">
            {{ formatCurrency(account.balance) }}
          </span>
        </div>
        <div class="summary-details">
          <div class="detail">
            <span class="label">Account Number</span>
            <span class="value">{{ account.account_number || 'N/A' }}</span>
          </div>
          <div class="detail">
            <span class="label">Currency</span>
            <span class="value">{{ account.currency }}</span>
          </div>
          <div class="detail">
            <span class="label">Status</span>
            <span class="badge" :class="account.is_active ? 'badge-success' : 'badge-warning'">
              {{ account.is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
          <h3 class="card-title">Recent Transactions</h3>
        </div>
        <div class="table-container" style="border: none;">
          <table>
            <thead>
              <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Category</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr 
                v-for="tx in account.transactions" 
                :key="tx.id"
                class="clickable-row"
                @click="openTransactionDetail(tx)"
              >
                <td>{{ formatDate(tx.transaction_date) }}</td>
                <td>{{ tx.description }}</td>
                <td>
                  <span class="category-dot" :style="{ backgroundColor: tx.category?.color }"></span>
                  {{ tx.category?.name }}
                </td>
                <td :class="tx.type === 'credit' ? 'amount positive' : 'amount negative'">
                  {{ tx.type === 'credit' ? '+' : '-' }} {{ formatCurrency(tx.amount) }}
                </td>
              </tr>
              <tr v-if="!account.transactions?.length">
                <td colspan="4" style="text-align: center; color: var(--text-tertiary);">
                  No transactions found
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
  </div>
</template>

<script setup>
import { inject } from 'vue'

const props = defineProps({
  account: Object,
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

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

const openTransactionDetail = (tx) => {
  tabManager?.addTab({
    id: `transaction-${tx.id}`,
    title: tx.description.substring(0, 20) + '...',
    icon: 'file',
    route: `/transactions/${tx.id}`,
    routeName: 'transactions.show',
    params: { id: tx.id },
    component: 'Transactions/Show',
    closable: true,
  })
}
</script>

<style scoped>
.account-summary {
  background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  color: white;
}

.summary-balance {
  text-align: center;
  margin-bottom: 1.5rem;
}

.summary-balance .label {
  display: block;
  font-size: 0.875rem;
  opacity: 0.9;
  margin-bottom: 0.5rem;
}

.summary-balance .value {
  font-size: 2.5rem;
  font-weight: 700;
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
}

.summary-balance .value.positive {
  color: #a7f3d0;
}

.summary-balance .value.negative {
  color: #fecaca;
}

.summary-details {
  display: flex;
  justify-content: space-around;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.detail {
  text-align: center;
}

.detail .label {
  display: block;
  font-size: 0.75rem;
  opacity: 0.8;
  margin-bottom: 0.25rem;
}

.detail .value {
  font-size: 0.9rem;
  font-weight: 600;
}
</style>
