<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">Transaction Details</h1>
        <p class="page-subtitle">{{ transaction.description }}</p>
      </div>

      <div class="transaction-detail-card">
        <!-- Amount Header -->
        <div class="detail-header" :class="transaction.type">
          <div class="detail-type">
            {{ transaction.type === 'credit' ? 'Income' : 'Expense' }}
          </div>
          <div class="detail-amount">
            {{ transaction.type === 'credit' ? '+' : '-' }}
            {{ formatCurrency(transaction.amount) }}
          </div>
        </div>

        <!-- Details Grid -->
        <div class="detail-grid">
          <div class="detail-item">
            <span class="detail-label">Date</span>
            <span class="detail-value">{{ formatDate(transaction.transaction_date) }}</span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Account</span>
            <span class="detail-value">
              {{ transaction.account?.name }}
              <small>{{ transaction.account?.bank_name }}</small>
            </span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Category</span>
            <span class="detail-value">
              <span 
                class="category-dot" 
                :style="{ backgroundColor: transaction.category?.color }"
              ></span>
              {{ transaction.category?.name }}
            </span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Reference Number</span>
            <span class="detail-value mono">
              {{ transaction.reference_number || 'N/A' }}
            </span>
          </div>
        </div>

        <!-- Notes -->
        <div class="detail-notes" v-if="transaction.notes">
          <span class="detail-label">Notes</span>
          <p class="detail-notes-content">{{ transaction.notes }}</p>
        </div>

        <!-- Metadata -->
        <div class="detail-meta">
          <span>Created: {{ formatDateTime(transaction.created_at) }}</span>
          <span>Updated: {{ formatDateTime(transaction.updated_at) }}</span>
        </div>
      </div>
  </div>
</template>

<script setup>

const props = defineProps({
  transaction: Object,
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
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const formatDateTime = (date) => {
  return new Date(date).toLocaleString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>

<style scoped>
.transaction-detail-card {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

.detail-header {
  padding: 2rem;
  text-align: center;
}

.detail-header.credit {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.05));
}

.detail-header.debit {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.05));
}

.detail-type {
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 0.5rem;
}

.detail-header.credit .detail-type {
  color: var(--success-color);
}

.detail-header.debit .detail-type {
  color: var(--danger-color);
}

.detail-amount {
  font-size: 3rem;
  font-weight: 700;
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
}

.detail-header.credit .detail-amount {
  color: var(--success-color);
}

.detail-header.debit .detail-amount {
  color: var(--danger-color);
}

.detail-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1px;
  background: var(--border-color);
  border-top: 1px solid var(--border-color);
}

.detail-item {
  padding: 1.25rem;
  background: var(--bg-secondary);
}

.detail-label {
  display: block;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-tertiary);
  margin-bottom: 0.5rem;
}

.detail-value {
  font-size: 1rem;
  color: var(--text-primary);
}

.detail-value small {
  display: block;
  font-size: 0.8rem;
  color: var(--text-secondary);
  margin-top: 0.25rem;
}

.detail-value.mono {
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
}

.detail-notes {
  padding: 1.25rem;
  background: var(--bg-secondary);
  border-top: 1px solid var(--border-color);
}

.detail-notes-content {
  margin: 0;
  color: var(--text-primary);
  line-height: 1.6;
}

.detail-meta {
  display: flex;
  justify-content: space-between;
  padding: 1rem 1.25rem;
  background: var(--bg-primary);
  border-top: 1px solid var(--border-color);
  font-size: 0.75rem;
  color: var(--text-tertiary);
}
</style>
