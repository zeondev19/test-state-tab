<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">Transactions</h1>
        <p class="page-subtitle">View and manage all your financial transactions.</p>
      </div>

      <!-- Filters -->
      <div class="filters-bar">
        <select class="form-select" v-model="selectedType" @change="applyFilters">
          <option value="">All Types</option>
          <option value="credit">Income (Credit)</option>
          <option value="debit">Expense (Debit)</option>
        </select>

        <select class="form-select" v-model="selectedAccount" @change="applyFilters">
          <option value="">All Accounts</option>
          <option v-for="acc in accounts" :key="acc.id" :value="acc.id">
            {{ acc.name }}
          </option>
        </select>

        <select class="form-select" v-model="selectedCategory" @change="applyFilters">
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">
            {{ cat.name }}
          </option>
        </select>
      </div>

      <!-- Transactions Table -->
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Description</th>
              <th>Account</th>
              <th>Category</th>
              <th>Reference</th>
              <th>Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr 
              v-for="tx in transactions.data" 
              :key="tx.id"
              class="clickable-row"
              @click="openTransactionDetail(tx)"
            >
              <td>{{ formatDate(tx.transaction_date) }}</td>
              <td>
                <div class="tx-description">{{ tx.description }}</div>
                <div class="tx-notes" v-if="tx.notes">{{ tx.notes }}</div>
              </td>
              <td>{{ tx.account?.name }}</td>
              <td>
                <span class="category-dot" :style="{ backgroundColor: tx.category?.color }"></span>
                {{ tx.category?.name }}
              </td>
              <td class="tx-reference">{{ tx.reference_number || '-' }}</td>
              <td :class="tx.type === 'credit' ? 'amount positive' : 'amount negative'">
                {{ tx.type === 'credit' ? '+' : '-' }} {{ formatCurrency(tx.amount) }}
              </td>
            </tr>
            <tr v-if="!transactions.data?.length">
              <td colspan="6" style="text-align: center; color: var(--text-tertiary); padding: 2rem;">
                No transactions found matching your filters.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="pagination" v-if="transactions.last_page > 1">
        <button 
          class="btn btn-secondary"
          :disabled="!transactions.prev_page_url"
          @click="goToPage(transactions.current_page - 1)"
        >
          ← Previous
        </button>
        <span class="pagination-info">
          Page {{ transactions.current_page }} of {{ transactions.last_page }}
        </span>
        <button 
          class="btn btn-secondary"
          :disabled="!transactions.next_page_url"
          @click="goToPage(transactions.current_page + 1)"
        >
          Next →
        </button>
      </div>
  </div>
</template>

<script setup>
import { ref, inject } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  transactions: Object,
  accounts: Array,
  categories: Array,
  filters: Object,
})

const tabManager = inject('tabManager')

const selectedType = ref(props.filters?.type || '')
const selectedAccount = ref(props.filters?.account_id || '')
const selectedCategory = ref(props.filters?.category_id || '')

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

const applyFilters = () => {
  const params = {}
  if (selectedType.value) params.type = selectedType.value
  if (selectedAccount.value) params.account_id = selectedAccount.value
  if (selectedCategory.value) params.category_id = selectedCategory.value
  
  router.get('/transactions', params, {
    preserveState: true,
    preserveScroll: true,
  })
}

const goToPage = (page) => {
  const params = { ...props.filters, page }
  router.get('/transactions', params, {
    preserveState: true,
    preserveScroll: true,
  })
}

const openTransactionDetail = (tx) => {
  tabManager?.addTab({
    id: `transaction-${tx.id}`,
    title: tx.description.substring(0, 20) + (tx.description.length > 20 ? '...' : ''),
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
.filters-bar {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.filters-bar .form-select {
  max-width: 200px;
}

.tx-description {
  font-weight: 500;
  color: var(--text-primary);
}

.tx-notes {
  font-size: 0.8rem;
  color: var(--text-tertiary);
  margin-top: 0.25rem;
}

.tx-reference {
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
  font-size: 0.8rem;
  color: var(--text-tertiary);
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--border-color);
}

.pagination-info {
  font-size: 0.875rem;
  color: var(--text-secondary);
}
</style>
