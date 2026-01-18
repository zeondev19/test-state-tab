<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">Reports</h1>
        <p class="page-subtitle">Analyze your financial data and trends.</p>
      </div>

      <!-- Monthly Summary Chart -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Monthly Summary (Last 6 Months)</h3>
        </div>
        <div class="chart-container">
          <div class="chart-bars">
            <div 
              v-for="month in monthlySummary" 
              :key="month.month"
              class="chart-bar-group"
            >
              <div class="chart-bars-wrapper">
                <div 
                  class="chart-bar income"
                  :style="{ height: getBarHeight(month.income) + '%' }"
                  :title="'Income: ' + formatCurrency(month.income)"
                ></div>
                <div 
                  class="chart-bar expense"
                  :style="{ height: getBarHeight(month.expense) + '%' }"
                  :title="'Expense: ' + formatCurrency(month.expense)"
                ></div>
              </div>
              <div class="chart-label">{{ month.month }}</div>
            </div>
          </div>
          <div class="chart-legend">
            <div class="legend-item">
              <span class="legend-dot income"></span>
              Income
            </div>
            <div class="legend-item">
              <span class="legend-dot expense"></span>
              Expense
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-2" style="margin-top: 1.5rem;">
        <!-- Monthly Summary Table -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Monthly Breakdown</h3>
          </div>
          <div class="table-container" style="border: none;">
            <table>
              <thead>
                <tr>
                  <th>Month</th>
                  <th>Income</th>
                  <th>Expense</th>
                  <th>Net</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="month in monthlySummary" :key="month.month">
                  <td>{{ month.month }}</td>
                  <td class="amount positive">{{ formatCurrency(month.income) }}</td>
                  <td class="amount negative">{{ formatCurrency(month.expense) }}</td>
                  <td :class="month.net >= 0 ? 'amount positive' : 'amount negative'">
                    {{ formatCurrency(month.net) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Top Expense Categories -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Top Expense Categories</h3>
          </div>
          <div class="top-categories">
            <div 
              v-for="(cat, index) in topCategories" 
              :key="cat.id"
              class="top-category-item"
            >
              <div class="top-category-rank">{{ index + 1 }}</div>
              <div class="top-category-color" :style="{ backgroundColor: cat.color }"></div>
              <div class="top-category-info">
                <div class="top-category-name">{{ cat.name }}</div>
                <div class="top-category-bar">
                  <div 
                    class="top-category-bar-fill"
                    :style="{ 
                      width: getCategoryPercentage(cat.transactions_sum_amount) + '%',
                      backgroundColor: cat.color 
                    }"
                  ></div>
                </div>
              </div>
              <div class="top-category-amount">
                {{ formatCurrency(cat.transactions_sum_amount || 0) }}
              </div>
            </div>
            <div v-if="!topCategories?.length" class="empty-message">
              No expense data available
            </div>
          </div>
        </div>
      </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  monthlySummary: Array,
  topCategories: Array,
})

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value || 0)
}

const maxAmount = computed(() => {
  if (!props.monthlySummary?.length) return 1
  return Math.max(...props.monthlySummary.flatMap(m => [m.income, m.expense]))
})

const getBarHeight = (amount) => {
  if (!amount || maxAmount.value === 0) return 0
  return (amount / maxAmount.value) * 100
}

const getCategoryPercentage = (amount) => {
  if (!props.topCategories?.length) return 0
  const max = props.topCategories[0]?.transactions_sum_amount || 1
  return ((amount || 0) / max) * 100
}
</script>

<style scoped>
.chart-container {
  padding: 1rem 0;
}

.chart-bars {
  display: flex;
  justify-content: space-around;
  align-items: flex-end;
  height: 200px;
  padding: 0 1rem;
  border-bottom: 1px solid var(--border-color);
}

.chart-bar-group {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  flex: 1;
}

.chart-bars-wrapper {
  display: flex;
  gap: 4px;
  align-items: flex-end;
  height: 180px;
}

.chart-bar {
  width: 24px;
  border-radius: 4px 4px 0 0;
  transition: height 0.5s ease;
}

.chart-bar.income {
  background: linear-gradient(to top, var(--success-color), #86efac);
}

.chart-bar.expense {
  background: linear-gradient(to top, var(--danger-color), #fca5a5);
}

.chart-label {
  font-size: 0.75rem;
  color: var(--text-secondary);
  text-align: center;
}

.chart-legend {
  display: flex;
  justify-content: center;
  gap: 2rem;
  margin-top: 1rem;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  color: var(--text-secondary);
}

.legend-dot {
  width: 12px;
  height: 12px;
  border-radius: 3px;
}

.legend-dot.income {
  background: var(--success-color);
}

.legend-dot.expense {
  background: var(--danger-color);
}

.top-categories {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.top-category-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem;
  background: var(--hover-bg);
  border-radius: var(--radius-md);
}

.top-category-rank {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: var(--bg-tertiary);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--text-secondary);
}

.top-category-color {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.top-category-info {
  flex: 1;
}

.top-category-name {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--text-primary);
  margin-bottom: 0.25rem;
}

.top-category-bar {
  height: 4px;
  background: var(--bg-tertiary);
  border-radius: 2px;
  overflow: hidden;
}

.top-category-bar-fill {
  height: 100%;
  border-radius: 2px;
  transition: width 0.5s ease;
}

.top-category-amount {
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--danger-color);
}

.empty-message {
  text-align: center;
  color: var(--text-tertiary);
  padding: 2rem;
}
</style>
