<template>
  <div class="page fade-in">
      <div class="page-header">
        <div class="category-header-icon" :style="{ backgroundColor: category.color }">
          {{ category.type === 'income' ? '📈' : '📉' }}
        </div>
        <div>
          <h1 class="page-title">{{ category.name }}</h1>
          <p class="page-subtitle">{{ category.type === 'income' ? 'Income' : 'Expense' }} Category</p>
        </div>
      </div>

      <!-- Category Summary -->
      <div class="category-summary" :style="{ borderLeftColor: category.color }">
        <div class="summary-stat">
          <div class="summary-value">{{ category.transactions?.length || 0 }}</div>
          <div class="summary-label">Total Transactions</div>
        </div>
        <div class="summary-stat">
          <div class="summary-value" :class="category.type === 'income' ? 'positive' : 'negative'">
            {{ formatCurrency(totalAmount) }}
          </div>
          <div class="summary-label">Total Amount</div>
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
                <th>Account</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr 
                v-for="tx in category.transactions" 
                :key="tx.id"
                class="clickable-row"
                @click="openTransactionDetail(tx)"
              >
                <td>{{ formatDate(tx.transaction_date) }}</td>
                <td>{{ tx.description }}</td>
                <td>{{ tx.account?.name }}</td>
                <td :class="tx.type === 'credit' ? 'amount positive' : 'amount negative'">
                  {{ tx.type === 'credit' ? '+' : '-' }} {{ formatCurrency(tx.amount) }}
                </td>
              </tr>
              <tr v-if="!category.transactions?.length">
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
import { computed, inject } from 'vue'

const props = defineProps({
  category: Object,
})

const tabManager = inject('tabManager')

const totalAmount = computed(() => {
  return props.category.transactions?.reduce((sum, tx) => sum + parseFloat(tx.amount), 0) || 0
})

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
.page-header {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.category-header-icon {
  width: 60px;
  height: 60px;
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.75rem;
}

.category-summary {
  display: flex;
  gap: 2rem;
  padding: 1.5rem;
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-left: 4px solid;
  border-radius: var(--radius-lg);
}

.summary-stat {
  text-align: center;
}

.summary-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--text-primary);
}

.summary-value.positive {
  color: var(--success-color);
}

.summary-value.negative {
  color: var(--danger-color);
}

.summary-label {
  font-size: 0.875rem;
  color: var(--text-secondary);
  margin-top: 0.25rem;
}
</style>
