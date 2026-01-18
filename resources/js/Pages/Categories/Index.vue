<template>
  <div class="page fade-in">
      <div class="page-header">
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Organize your transactions by category.</p>
      </div>

      <div class="categories-grid">
        <!-- Income Categories -->
        <div class="category-section">
          <h3 class="section-title">
            <span class="section-icon">📈</span>
            Income Categories
          </h3>
          <div class="categories-list">
            <div 
              v-for="cat in incomeCategories" 
              :key="cat.id"
              class="category-item"
              @click="openCategoryDetail(cat)"
            >
              <div class="category-color" :style="{ backgroundColor: cat.color }"></div>
              <div class="category-info">
                <div class="category-name">{{ cat.name }}</div>
                <div class="category-stats">
                  {{ cat.transactions_count }} transactions
                </div>
              </div>
              <div class="category-amount positive">
                {{ formatCurrency(cat.transactions_sum_amount || 0) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Expense Categories -->
        <div class="category-section">
          <h3 class="section-title">
            <span class="section-icon">📉</span>
            Expense Categories
          </h3>
          <div class="categories-list">
            <div 
              v-for="cat in expenseCategories" 
              :key="cat.id"
              class="category-item"
              @click="openCategoryDetail(cat)"
            >
              <div class="category-color" :style="{ backgroundColor: cat.color }"></div>
              <div class="category-info">
                <div class="category-name">{{ cat.name }}</div>
                <div class="category-stats">
                  {{ cat.transactions_count }} transactions
                </div>
              </div>
              <div class="category-amount negative">
                {{ formatCurrency(cat.transactions_sum_amount || 0) }}
              </div>
            </div>
          </div>
        </div>
      </div>
  </div>
</template>

<script setup>
import { computed, inject } from 'vue'

const props = defineProps({
  categories: Array,
})

const tabManager = inject('tabManager')

const incomeCategories = computed(() => 
  props.categories?.filter(c => c.type === 'income') || []
)

const expenseCategories = computed(() => 
  props.categories?.filter(c => c.type === 'expense') || []
)

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value || 0)
}

const openCategoryDetail = (cat) => {
  tabManager?.addTab({
    id: `category-${cat.id}`,
    title: cat.name,
    icon: 'tag',
    route: `/categories/${cat.id}`,
    routeName: 'categories.show',
    params: { id: cat.id },
    component: 'Categories/Show',
    closable: true,
  })
}
</script>

<style scoped>
.categories-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

@media (max-width: 768px) {
  .categories-grid {
    grid-template-columns: 1fr;
  }
}

.category-section {
  background: var(--glass-bg);
  border: 1px solid var(--glass-border);
  border-radius: var(--radius-lg);
  padding: 1.25rem;
}

.section-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 1rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid var(--border-color);
}

.section-icon {
  font-size: 1.25rem;
}

.categories-list {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.category-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.875rem;
  background: var(--hover-bg);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: all 0.2s ease;
}

.category-item:hover {
  background: var(--active-bg);
  transform: translateX(4px);
}

.category-color {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  flex-shrink: 0;
}

.category-info {
  flex: 1;
}

.category-name {
  font-weight: 600;
  color: var(--text-primary);
}

.category-stats {
  font-size: 0.8rem;
  color: var(--text-tertiary);
}

.category-amount {
  font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
  font-weight: 600;
  font-size: 0.9rem;
}

.category-amount.positive {
  color: var(--success-color);
}

.category-amount.negative {
  color: var(--danger-color);
}
</style>
