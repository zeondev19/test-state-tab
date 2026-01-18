<template>
  <div class="tab-bar" v-if="tabs.length > 0">
    <div class="tabs-container">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        class="tab"
        :class="{ active: tab.id === activeTabId }"
        @click="$emit('select-tab', tab.id)"
      >
        <span class="tab-icon">{{ getIcon(tab.icon) }}</span>
        <span class="tab-title">{{ tab.title }}</span>
        <button
          v-if="tab.closable"
          class="tab-close"
          @click.stop="$emit('close-tab', tab.id)"
          title="Close tab"
        >
          ×
        </button>
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  tabs: {
    type: Array,
    required: true,
  },
  activeTabId: {
    type: String,
    default: null,
  },
})

defineEmits(['select-tab', 'close-tab'])

// Icon mapping
const iconMap = {
  home: '🏠',
  bank: '🏦',
  'credit-card': '💳',
  tag: '🏷️',
  chart: '📊',
  file: '📄',
  default: '📋',
}

const getIcon = (icon) => {
  return iconMap[icon] || iconMap.default
}
</script>

<style scoped>
.tab-bar {
  background: var(--tab-bar-bg);
  border-bottom: 1px solid var(--border-color);
  padding: 0.5rem 1rem 0;
}

.tabs-container {
  display: flex;
  gap: 0.25rem;
  overflow-x: auto;
  scrollbar-width: thin;
}

.tabs-container::-webkit-scrollbar {
  height: 4px;
}

.tabs-container::-webkit-scrollbar-thumb {
  background: var(--border-color);
  border-radius: 2px;
}

.tab {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.625rem 1rem;
  background: transparent;
  border: none;
  border-radius: 0.5rem 0.5rem 0 0;
  color: var(--text-secondary);
  font-size: 0.85rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: nowrap;
  position: relative;
}

.tab:hover {
  background: var(--hover-bg);
  color: var(--text-primary);
}

.tab.active {
  background: var(--bg-secondary);
  color: var(--primary-color);
  font-weight: 600;
}

.tab.active::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: var(--primary-color);
  border-radius: 2px 2px 0 0;
}

.tab-icon {
  font-size: 1rem;
}

.tab-title {
  max-width: 150px;
  overflow: hidden;
  text-overflow: ellipsis;
}

.tab-close {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 18px;
  height: 18px;
  padding: 0;
  background: transparent;
  border: none;
  border-radius: 50%;
  color: var(--text-tertiary);
  font-size: 1rem;
  line-height: 1;
  cursor: pointer;
  transition: all 0.2s ease;
  margin-left: 0.25rem;
}

.tab-close:hover {
  background: var(--danger-color);
  color: white;
}
</style>
