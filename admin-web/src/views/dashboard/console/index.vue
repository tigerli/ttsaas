<!-- 工作台页面 -->
<template>
  <Statistics v-if="dashboard === 'statistics'" />
  <Work v-else />
</template>

<script setup lang="ts">
  import { useCommon } from '@/hooks/core/useCommon'
  import { useUserStore } from '@/store/modules/user'
  import { storeToRefs } from 'pinia'
  import Statistics from '../statistics/index.vue'
  import Work from '../work/index.vue'

  defineOptions({ name: 'Console' })

  const userStore = useUserStore()
  const { getUserInfo } = storeToRefs(userStore)
  const dashboard = computed(() => getUserInfo.value.dashboard || 'statistics')

  const { scrollToTop } = useCommon()
  scrollToTop()
</script>
