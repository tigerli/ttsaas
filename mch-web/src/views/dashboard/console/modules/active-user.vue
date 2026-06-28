<template>
  <div class="art-card h-105 p-4 box-border mb-5 max-sm:mb-4">
    <div class="art-card-header">
      <div class="title">
        <h4>近期操作统计</h4>
      </div>
    </div>
    <ArtBarChart
      class="box-border p-2"
      barWidth="50%"
      height="calc(100% - 40px)"
      :showAxisLine="false"
      :data="yData"
      :xAxisData="xData"
    />
  </div>
</template>

<script setup lang="ts">
  import { fetchLoginBarChart } from '@/api/dashboard'

  /**
   * 登录数据
   */
  const yData = ref<number[]>([])

  /**
   * 时间数据
   */
  const xData = ref<string[]>([])

  onMounted(async () => {
    fetchLoginBarChart().then((data) => {
      yData.value = data.operateTrend?.count || []
      xData.value = data.operateTrend?.date || []
    })
  })
</script>
