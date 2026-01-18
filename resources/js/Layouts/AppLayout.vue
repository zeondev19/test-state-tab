<template>
  <div class="app-layout">
    <!-- Sidebar -->
    <Sidebar @open-tab="handleOpenTab" />

    <!-- Main Content Area -->
    <div class="main-area">
      <!-- Tab Bar -->
      <TabBar
        :tabs="tabs"
        :active-tab-id="activeTabId"
        @select-tab="handleSelectTab"
        @close-tab="handleCloseTab"
      />

      <!-- Page Content - rendered by Inertia -->
      <div class="tab-content">
        <slot />
      </div>
    </div>
  </div>
</template>

<script setup>
import { provide, onMounted, watch } from 'vue'
import { usePage, router } from '@inertiajs/vue3'
import { useTabManager } from '../composables/useTabManager'
import Sidebar from '../Components/Sidebar.vue'
import TabBar from '../Components/TabBar.vue'

// Initialize tab manager
const { 
  tabs, 
  activeTabId, 
  activeTab,
  addTab, 
  closeTab, 
  focusTab,
  hasTab,
  updateTabProps,
} = useTabManager()

// Provide tab manager to child components
provide('tabManager', {
  addTab,
  closeTab,
  focusTab,
  hasTab,
  tabs,
  activeTabId,
  activeTab,
})

// Get current Inertia page
const page = usePage()

// Map Inertia component names to tab config
const componentToTabConfig = {
  'Dashboard': { id: 'dashboard', title: 'Dashboard', icon: 'home', route: '/', closable: false },
  'Accounts/Index': { id: 'accounts', title: 'Accounts', icon: 'bank', route: '/accounts', closable: true },
  'Transactions/Index': { id: 'transactions', title: 'Transactions', icon: 'credit-card', route: '/transactions', closable: true },
  'Categories/Index': { id: 'categories', title: 'Categories', icon: 'tag', route: '/categories', closable: true },
  'Reports/Index': { id: 'reports', title: 'Reports', icon: 'chart', route: '/reports', closable: true },
}

// Handle opening tabs from sidebar
const handleOpenTab = (tabConfig) => {
  // Check if tab already exists
  if (hasTab(tabConfig.id)) {
    focusTab(tabConfig.id)
    // Navigate to the route
    router.visit(tabConfig.route, { preserveState: true })
  } else {
    // Add new tab and navigate
    addTab({
      ...tabConfig,
      component: tabConfig.component,
    })
    router.visit(tabConfig.route)
  }
}

// Handle selecting an existing tab
const handleSelectTab = (tabId) => {
  const tab = tabs.value.find(t => t.id === tabId)
  if (tab) {
    focusTab(tabId)
    router.visit(tab.route, { preserveState: true })
  }
}

// Handle closing a tab
const handleCloseTab = (tabId) => {
  const wasActive = activeTabId.value === tabId
  closeTab(tabId)
  
  // If we closed the active tab, navigate to the new active tab
  if (wasActive && activeTab.value) {
    router.visit(activeTab.value.route, { preserveState: true })
  }
}

// Sync current page with tabs
watch(() => page.component, (component) => {
  if (!component) return

  // Check if this is a detail page (has ID in URL)
  const url = page.url
  const isDetailPage = url.match(/\/(accounts|transactions|categories)\/(\d+)/)
  
  if (isDetailPage) {
    // Handle detail pages dynamically
    const [, type, id] = isDetailPage
    const titles = {
      accounts: page.props.account?.name || 'Account',
      transactions: page.props.transaction?.description?.substring(0, 20) || 'Transaction',
      categories: page.props.category?.name || 'Category',
    }
    
    const tabId = `${type.slice(0, -1)}-${id}` // e.g., "account-1"
    if (!hasTab(tabId)) {
      addTab({
        id: tabId,
        title: titles[type],
        icon: type === 'accounts' ? 'bank' : type === 'transactions' ? 'file' : 'tag',
        route: url,
        component: component,
        closable: true,
      })
    } else {
      focusTab(tabId)
    }
  } else {
    // Handle index pages
    const config = componentToTabConfig[component]
    if (config) {
      if (!hasTab(config.id)) {
        addTab({
          ...config,
          component: component,
        })
      } else {
        focusTab(config.id)
      }
    }
  }
}, { immediate: true })

// Initialize with dashboard tab on mount
onMounted(() => {
  if (tabs.value.length === 0 && page.component) {
    const config = componentToTabConfig[page.component]
    if (config) {
      addTab({
        ...config,
        component: page.component,
      })
    }
  }
})
</script>

<style scoped>
.app-layout {
  display: flex;
  min-height: 100vh;
  background: var(--bg-primary);
}

.main-area {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.tab-content {
  flex: 1;
  overflow-y: auto;
  padding: 1.5rem;
  background: var(--bg-secondary);
}
</style>
