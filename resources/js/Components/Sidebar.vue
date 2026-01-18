<template>
  <aside class="sidebar">
    <div class="sidebar-header">
      <div class="logo">
        <span class="logo-icon">💰</span>
        <span class="logo-text">Finance</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <button
          v-for="item in mainMenuItems"
          :key="item.id"
          class="nav-item"
          :class="{ active: isActive(item.id) }"
          @click="openTab(item)"
        >
          <span class="nav-icon">{{ item.icon }}</span>
          <span class="nav-label">{{ item.title }}</span>
        </button>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Finance</div>
        <button
          v-for="item in financeMenuItems"
          :key="item.id"
          class="nav-item"
          :class="{ active: isActive(item.id) }"
          @click="openTab(item)"
        >
          <span class="nav-icon">{{ item.icon }}</span>
          <span class="nav-label">{{ item.title }}</span>
        </button>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Analytics</div>
        <button
          v-for="item in analyticsMenuItems"
          :key="item.id"
          class="nav-item"
          :class="{ active: isActive(item.id) }"
          @click="openTab(item)"
        >
          <span class="nav-icon">{{ item.icon }}</span>
          <span class="nav-label">{{ item.title }}</span>
        </button>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar">👤</div>
        <div class="user-details">
          <div class="user-name">Finance User</div>
          <div class="user-role">Administrator</div>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { inject, computed } from 'vue'

const emit = defineEmits(['open-tab'])

// Inject tab manager to check active state
const tabManager = inject('tabManager')

// Menu items configuration
const mainMenuItems = [
  {
    id: 'dashboard',
    title: 'Dashboard',
    icon: '🏠',
    route: '/',
    routeName: 'dashboard',
    component: 'Dashboard',
    closable: false,
  },
]

const financeMenuItems = [
  {
    id: 'accounts',
    title: 'Accounts',
    icon: '🏦',
    route: '/accounts',
    routeName: 'accounts.index',
    component: 'Accounts/Index',
    closable: true,
  },
  {
    id: 'transactions',
    title: 'Transactions',
    icon: '💳',
    route: '/transactions',
    routeName: 'transactions.index',
    component: 'Transactions/Index',
    closable: true,
  },
  {
    id: 'categories',
    title: 'Categories',
    icon: '🏷️',
    route: '/categories',
    routeName: 'categories.index',
    component: 'Categories/Index',
    closable: true,
  },
]

const analyticsMenuItems = [
  {
    id: 'reports',
    title: 'Reports',
    icon: '📊',
    route: '/reports',
    routeName: 'reports.index',
    component: 'Reports/Index',
    closable: true,
  },
]

// Check if menu item's tab is currently active
const isActive = (id) => {
  return tabManager?.activeTabId?.value === id
}

// Open tab via emit (parent handles the actual tab creation)
const openTab = (item) => {
  emit('open-tab', item)
}
</script>

<style scoped>
.sidebar {
  width: 260px;
  background: var(--sidebar-bg);
  border-right: 1px solid var(--border-color);
  display: flex;
  flex-direction: column;
  flex-shrink: 0;
}

.sidebar-header {
  padding: 1.25rem 1rem;
  border-bottom: 1px solid var(--border-color);
}

.logo {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.logo-icon {
  font-size: 1.75rem;
}

.logo-text {
  font-size: 1.25rem;
  font-weight: 700;
  background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.sidebar-nav {
  flex: 1;
  padding: 1rem 0;
  overflow-y: auto;
}

.nav-section {
  margin-bottom: 1.5rem;
}

.nav-section-title {
  padding: 0 1rem;
  margin-bottom: 0.5rem;
  font-size: 0.7rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-tertiary);
}

.nav-item {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  border: none;
  background: transparent;
  color: var(--text-secondary);
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  text-align: left;
}

.nav-item:hover {
  background: var(--hover-bg);
  color: var(--text-primary);
}

.nav-item.active {
  background: var(--active-bg);
  color: var(--primary-color);
  border-right: 3px solid var(--primary-color);
}

.nav-icon {
  font-size: 1.25rem;
  width: 1.5rem;
  text-align: center;
}

.nav-label {
  flex: 1;
}

.sidebar-footer {
  padding: 1rem;
  border-top: 1px solid var(--border-color);
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: var(--hover-bg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
}

.user-details {
  flex: 1;
}

.user-name {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-primary);
}

.user-role {
  font-size: 0.75rem;
  color: var(--text-tertiary);
}
</style>
