import { ref, computed, readonly } from 'vue'

/**
 * Tab Manager Composable
 * 
 * Manages the in-app tab system for the finance dashboard.
 * Tabs are purely frontend UI state - backend has no knowledge of tabs.
 * 
 * Key design decisions:
 * - Tab state is reactive and shared across components via provide/inject
 * - Each tab has a unique ID to prevent duplicates
 * - Tabs can store route params for detail pages (e.g., transaction/:id)
 * - Max tab limit prevents memory issues
 * - KeepAlive integration preserves component state when switching tabs
 */

const MAX_TABS = 15

// Shared state (singleton pattern)
const tabs = ref([])
const activeTabId = ref(null)

/**
 * Tab structure:
 * {
 *   id: string           - Unique identifier (e.g., 'dashboard', 'transaction-123')
 *   title: string        - Display title in tab bar
 *   icon: string         - Icon name for visual identification
 *   route: string        - Route path (e.g., '/transactions/123')
 *   routeName: string    - Named route (e.g., 'transactions.show')
 *   params: object       - Route parameters
 *   component: string    - Inertia page component name
 *   closable: boolean    - Whether tab can be closed (dashboard might be permanent)
 *   props: object        - Props passed to the component
 * }
 */

export function useTabManager() {
  /**
   * Add a new tab or focus existing one
   * This is the main method called from sidebar navigation
   */
  const addTab = (config) => {
    const {
      id,
      title,
      icon = 'file',
      route,
      routeName,
      params = {},
      component,
      closable = true,
      props = {},
    } = config

    // Check if tab already exists
    const existingTab = tabs.value.find(tab => tab.id === id)
    if (existingTab) {
      // Focus existing tab instead of creating duplicate
      focusTab(id)
      return existingTab
    }

    // Enforce max tab limit
    if (tabs.value.length >= MAX_TABS) {
      // Close oldest closable tab
      const closableTab = tabs.value.find(tab => tab.closable)
      if (closableTab) {
        closeTab(closableTab.id)
      } else {
        console.warn('Cannot open more tabs: max limit reached')
        return null
      }
    }

    // Create new tab
    const newTab = {
      id,
      title,
      icon,
      route,
      routeName,
      params,
      component,
      closable,
      props,
      openedAt: Date.now(),
    }

    tabs.value.push(newTab)
    activeTabId.value = id

    return newTab
  }

  /**
   * Close a tab by ID
   * Handles active tab reassignment
   */
  const closeTab = (id) => {
    const index = tabs.value.findIndex(tab => tab.id === id)
    if (index === -1) return false

    const tab = tabs.value[index]
    if (!tab.closable) {
      console.warn('Cannot close non-closable tab:', id)
      return false
    }

    // Remove the tab
    tabs.value.splice(index, 1)

    // If we closed the active tab, activate another
    if (activeTabId.value === id) {
      if (tabs.value.length > 0) {
        // Prefer the tab to the left, or the first tab
        const newIndex = Math.max(0, index - 1)
        activeTabId.value = tabs.value[newIndex]?.id || tabs.value[0]?.id
      } else {
        activeTabId.value = null
      }
    }

    return true
  }

  /**
   * Focus/activate a tab by ID
   */
  const focusTab = (id) => {
    const tab = tabs.value.find(tab => tab.id === id)
    if (tab) {
      activeTabId.value = id
      return true
    }
    return false
  }

  /**
   * Get a tab by ID
   */
  const getTabById = (id) => {
    return tabs.value.find(tab => tab.id === id) || null
  }

  /**
   * Get the currently active tab
   */
  const activeTab = computed(() => {
    return tabs.value.find(tab => tab.id === activeTabId.value) || null
  })

  /**
   * Check if a tab with given ID exists
   */
  const hasTab = (id) => {
    return tabs.value.some(tab => tab.id === id)
  }

  /**
   * Update tab props (useful for refreshing data)
   */
  const updateTabProps = (id, newProps) => {
    const tab = tabs.value.find(tab => tab.id === id)
    if (tab) {
      tab.props = { ...tab.props, ...newProps }
      return true
    }
    return false
  }

  /**
   * Close all tabs except the specified one (or all closable tabs if no id)
   */
  const closeOtherTabs = (exceptId = null) => {
    tabs.value = tabs.value.filter(tab => 
      !tab.closable || tab.id === exceptId
    )
    
    // Ensure active tab is still valid
    if (!tabs.value.find(tab => tab.id === activeTabId.value)) {
      activeTabId.value = tabs.value[0]?.id || null
    }
  }

  /**
   * Clear all tabs (for logout, etc.)
   */
  const clearAllTabs = () => {
    tabs.value = []
    activeTabId.value = null
  }

  return {
    // State (readonly to prevent direct mutation)
    tabs: readonly(tabs),
    activeTabId: readonly(activeTabId),
    activeTab,
    
    // Actions
    addTab,
    closeTab,
    focusTab,
    getTabById,
    hasTab,
    updateTabProps,
    closeOtherTabs,
    clearAllTabs,
  }
}

// Export constants for external use
export const TAB_MAX_LIMIT = MAX_TABS
