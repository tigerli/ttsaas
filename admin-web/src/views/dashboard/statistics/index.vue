<template>
  <div>
    <ElRow :gutter="20" class="flex">
      <ElCol v-for="item in overviewStats" :key="item.label" :sm="12" :md="6" :lg="6">
        <div class="art-card h-50 p-5 mb-5 max-sm:mb-4">
          <div class="flex-cb">
            <p class="text-base font-medium text-g-900">{{ item.label }}</p>
            <ArtSvgIcon :icon="item.icon" class="text-lg text-g-500" />
          </div>
          <p class="mt-4 text-[28px] font-medium leading-none text-g-900">{{ item.value }}</p>
          <div class="mt-5 flex items-center gap-5">
            <div class="flex items-center gap-1 text-sm">
              <span class="text-g-700">周同比</span>
              <span class="font-medium text-g-900">{{ item.weekRate }}</span>
              <ArtSvgIcon
                :icon="item.weekTrend === 'up' ? 'ri:arrow-up-s-fill' : 'ri:arrow-down-s-fill'"
                :class="item.weekTrend === 'up' ? 'text-danger' : 'text-success'"
              />
            </div>
            <div class="flex items-center gap-1 text-sm">
              <span class="text-g-700">日同比</span>
              <span class="font-medium text-g-900">{{ item.dayRate }}</span>
              <ArtSvgIcon
                :icon="item.dayTrend === 'up' ? 'ri:arrow-up-s-fill' : 'ri:arrow-down-s-fill'"
                :class="item.dayTrend === 'up' ? 'text-danger' : 'text-success'"
              />
            </div>
          </div>
          <div class="mt-5 border-t border-g-300 pt-4">
            <span class="text-sm text-g-700">{{ item.footerLabel }}</span>
            <span class="ml-2 text-sm font-medium text-g-900">{{ item.footerValue }}</span>
          </div>
        </div>
      </ElCol>
    </ElRow>

    <div class="art-card p-5 mb-5 max-sm:mb-4">
      <div class="art-card-header flex-wrap gap-4">
        <div class="title">
          <h4>商户活跃趋势</h4>
          <p>登录次数与操作次数走势</p>
        </div>
        <div class="flex items-center gap-3 max-md:w-full max-md:flex-wrap">
          <div class="flex rounded-lg bg-fill-2 p-1">
            <button
              v-for="item in rangeTabs"
              :key="item.value"
              class="rounded-md px-3 py-1.5 text-sm transition"
              :class="activeRange === item.value ? 'bg-white text-theme shadow-sm' : 'text-g-600'"
              type="button"
              @click="setActiveRange(item.value)"
            >
              {{ item.label }}
            </button>
          </div>
          <ElDatePicker
            v-model="dateRange"
            type="daterange"
            range-separator="—"
            start-placeholder="开始日期"
            end-placeholder="结束日期"
            value-format="YYYY-MM-DD"
            class="max-md:!w-full"
          />
        </div>
      </div>
      <div class="mt-4 grid grid-cols-[minmax(0,1fr)_320px] gap-6 max-lg:grid-cols-1">
        <div class="h-96 min-h-0 max-sm:h-72">
          <ArtLineChart
            :key="activeRange"
            height="100%"
            :data="trendData"
            :xAxisData="trendXAxis"
            :colors="['#58b7f8', '#10a99a']"
            :showAreaColor="true"
            :showAxisLine="false"
            :showLegend="true"
            :smooth="false"
            symbol="circle"
            :symbolSize="6"
          />
        </div>
        <div class="h-96 min-w-0 rounded-lg bg-fill-2 p-4 max-sm:h-auto">
          <div class="mb-4 flex items-center justify-between gap-3">
            <div>
              <h4 class="text-base font-medium text-g-900">商户活跃排名</h4>
              <p class="mt-1 text-xs text-g-500">按操作次数排序</p>
            </div>
            <div class="size-9 rounded-lg flex-cc bg-theme/10">
              <ArtSvgIcon icon="ri:bar-chart-box-line" class="text-theme" />
            </div>
          </div>
          <div class="space-y-2">
            <div
              v-for="item in merchantRank"
              :key="item.name"
              class="flex items-center gap-3 rounded-lg bg-bg-color px-3 py-2.5"
            >
              <div
                class="size-7 shrink-0 rounded-lg flex-cc text-xs font-medium"
                :class="item.rank <= 3 ? 'bg-theme/10 text-theme' : 'bg-fill-2 text-g-600'"
              >
                {{ item.rank }}
              </div>
              <div class="min-w-0 flex-1">
                <p class="truncate text-sm text-g-800">{{ item.name }}</p>
                <p class="mt-0.5 text-xs text-g-500">操作次数</p>
              </div>
              <p class="text-sm font-medium text-g-900">{{ item.value }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <ElRow :gutter="20">
      <ElCol :sm="24" :lg="8">
        <div class="art-card h-96 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>核心指标</h4>
              <p>平台关键数据</p>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-4 mt-5">
            <div v-for="item in metricCards" :key="item.label" class="rounded-lg bg-fill-2 p-4">
              <div class="size-9 rounded-lg flex-cc bg-theme/10">
                <ArtSvgIcon :icon="item.icon" class="text-theme" />
              </div>
              <p class="mt-3 text-xs text-g-500">{{ item.label }}</p>
              <p class="mt-1 text-xl font-medium text-g-900">{{ item.value }}</p>
            </div>
          </div>
        </div>
      </ElCol>
      <ElCol :sm="24" :lg="8">
        <div class="art-card h-96 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>使用分布</h4>
              <p>租户功能使用排行</p>
            </div>
          </div>
          <ArtBarChart
            height="calc(100% - 40px)"
            :data="usageData"
            :xAxisData="usageXAxis"
            :colors="['#36c4c6']"
            :showAxisLine="false"
            :barWidth="18"
          />
        </div>
      </ElCol>
      <ElCol :sm="24" :lg="8">
        <div class="art-card h-96 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>运营概览</h4>
              <p>平台运营健康度</p>
            </div>
          </div>
          <ArtRadarChart
            height="calc(100% - 40px)"
            :indicator="radarIndicator"
            :data="radarData"
            :colors="['#56b7f7', '#10a99a']"
          />
        </div>
      </ElCol>
    </ElRow>
  </div>
</template>

<script setup lang="ts">
  import { computed, onMounted, ref } from 'vue'
  import { fetchStatistics } from '@/api/dashboard'
  import type { LineDataItem } from '@/types/component/chart'

  defineOptions({ name: 'DashboardStatistics' })

  type TrendType = 'up' | 'down'
  type RangeType = 'today' | 'week' | 'month' | 'year'

  interface OverviewStat {
    label: string
    value: string
    weekRate: string
    weekTrend: TrendType
    dayRate: string
    dayTrend: TrendType
    footerLabel: string
    footerValue: string
    icon: string
  }

  interface TrendItem {
    dateRange: string[]
    xAxis: string[]
    logins: number[]
    operations: number[]
  }

  interface MerchantRankItem {
    rank: number
    name: string
    value: string
  }

  interface MetricCard {
    label: string
    value: string
    icon: string
  }

  interface RadarDataItem {
    name: string
    value: number[]
  }

  interface StatisticsData {
    overviewStats: OverviewStat[]
    trendMap: Record<RangeType, TrendItem>
    merchantRank: MerchantRankItem[]
    metricCards: MetricCard[]
    usage: {
      xAxis: string[]
      data: number[]
    }
    radar: {
      indicator: Array<{ name: string; max: number }>
      data: RadarDataItem[]
    }
  }

  const defaultStatistics: StatisticsData = {
    overviewStats: [
    {
      label: '商户总数',
      value: '0',
      weekRate: '0%',
      weekTrend: 'up',
      dayRate: '0%',
      dayTrend: 'up',
      footerLabel: '今日新增',
      footerValue: '0 家',
      icon: 'ri:store-2-line'
    },
    {
      label: '正常商户',
      value: '0',
      weekRate: '0%',
      weekTrend: 'up',
      dayRate: '0%',
      dayTrend: 'up',
      footerLabel: '正常占比',
      footerValue: '0%',
      icon: 'ri:checkbox-circle-line'
    },
    {
      label: '即将到期',
      value: '0',
      weekRate: '0%',
      weekTrend: 'down',
      dayRate: '0%',
      dayTrend: 'down',
      footerLabel: '30 天内到期',
      footerValue: '0 家',
      icon: 'ri:time-line'
    },
    {
      label: '今日活跃',
      value: '0',
      weekRate: '0%',
      weekTrend: 'up',
      dayRate: '0%',
      dayTrend: 'up',
      footerLabel: '活跃商户占比',
      footerValue: '0%',
      icon: 'ri:pulse-line'
    }
    ],
    trendMap: {
      today: {
        dateRange: [],
        xAxis: [],
        logins: [],
        operations: []
      },
      week: {
        dateRange: [],
        xAxis: [],
        logins: [],
        operations: []
      },
      month: {
        dateRange: [],
        xAxis: [],
        logins: [],
        operations: []
      },
      year: {
        dateRange: [],
        xAxis: [],
        logins: [],
        operations: []
      }
    },
    merchantRank: [],
    metricCards: [
      { label: '今日新增商户', value: '0', icon: 'ri:store-line' },
      { label: '今日新增账号', value: '0', icon: 'ri:user-add-line' },
      { label: '今日发布消息', value: '0', icon: 'ri:notification-3-line' },
      { label: '今日已读消息', value: '0', icon: 'ri:checkbox-circle-line' }
    ],
    usage: {
      xAxis: ['商户', '账号', '消息', '角色', '设置', '日志'],
      data: [0, 0, 0, 0, 0, 0]
    },
    radar: {
      indicator: [
        { name: '商户活跃', max: 100 },
        { name: '账号活跃', max: 100 },
        { name: '消息触达', max: 100 },
        { name: '到期风险', max: 100 },
        { name: '异常登录', max: 100 },
        { name: '操作频次', max: 100 }
      ],
      data: [{ name: '本周', value: [0, 0, 0, 0, 0, 0] }]
    }
  }

  const statistics = ref<StatisticsData>(defaultStatistics)
  const overviewStats = computed(() => statistics.value.overviewStats)

  const activeRange = ref<RangeType>('today')
  const dateRange = ref<string[]>([])

  const rangeTabs: Array<{ label: string; value: RangeType }> = [
    { label: '今日', value: 'today' },
    { label: '本周', value: 'week' },
    { label: '本月', value: 'month' },
    { label: '全年', value: 'year' }
  ]

  const currentTrend = computed(() => statistics.value.trendMap[activeRange.value])
  const trendXAxis = computed(() => currentTrend.value.xAxis)
  const trendData = computed<LineDataItem[]>(() => [
    {
      name: '登录次数',
      data: currentTrend.value.logins,
      showAreaColor: true,
      symbol: 'circle'
    },
    {
      name: '操作次数',
      data: currentTrend.value.operations,
      showAreaColor: true,
      symbol: 'circle'
    }
  ])

  const setActiveRange = (range: RangeType) => {
    activeRange.value = range
    dateRange.value = [...statistics.value.trendMap[range].dateRange]
  }

  const merchantRank = computed(() => statistics.value.merchantRank)
  const metricCards = computed(() => statistics.value.metricCards)
  const usageXAxis = computed(() => statistics.value.usage.xAxis)
  const usageData = computed(() => statistics.value.usage.data)
  const radarIndicator = computed(() => statistics.value.radar.indicator)
  const radarData = computed(() => statistics.value.radar.data)

  const loadStatistics = async () => {
    const data = await fetchStatistics()
    statistics.value = {
      ...defaultStatistics,
      ...data,
      trendMap: {
        ...defaultStatistics.trendMap,
        ...(data?.trendMap || {})
      },
      usage: {
        ...defaultStatistics.usage,
        ...(data?.usage || {})
      },
      radar: {
        ...defaultStatistics.radar,
        ...(data?.radar || {})
      }
    }
    dateRange.value = [...statistics.value.trendMap[activeRange.value].dateRange]
  }

  onMounted(() => {
    loadStatistics()
  })
</script>
