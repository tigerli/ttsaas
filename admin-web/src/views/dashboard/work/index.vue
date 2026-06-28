<template>
  <div>
    <div class="art-card p-5 mb-5 max-sm:mb-4">
      <div class="flex-cb gap-4 max-md:block">
        <div>
          <h3 class="text-xl font-medium text-g-900">你好，{{ username }}</h3>
          <p class="mt-2 text-sm text-g-600">
            今天有 {{ todoCount }} 项待办，{{ messageCount }} 条商户消息发布记录。
          </p>
        </div>
        <div class="grid grid-cols-3 gap-3 max-md:mt-5 max-sm:grid-cols-1">
          <div v-for="item in personalStats" :key="item.label" class="rounded-lg bg-fill-2 px-5 py-3">
            <p class="text-xs text-g-500">{{ item.label }}</p>
            <p class="mt-1 text-xl font-medium text-g-900">{{ item.value }}</p>
          </div>
        </div>
      </div>
    </div>

    <ElRow :gutter="20">
      <ElCol :sm="24" :lg="14">
        <div class="art-card h-96 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>快捷入口</h4>
              <p>常用后台功能</p>
            </div>
          </div>
          <div class="grid grid-cols-4 gap-4 mt-5 max-md:grid-cols-2">
            <button
              v-for="item in quickActions"
              :key="item.label"
              class="rounded-lg bg-fill-2 p-4 text-left transition hover:bg-theme/10"
              type="button"
              @click="goPage(item.path)"
            >
              <div class="size-10 rounded-lg flex-cc bg-theme/10">
                <ArtSvgIcon :icon="item.icon" class="text-xl text-theme" />
              </div>
              <p class="mt-3 text-sm font-medium text-g-800">{{ item.label }}</p>
              <p class="mt-1 text-xs text-g-500">{{ item.desc }}</p>
            </button>
          </div>
        </div>
      </ElCol>
      <ElCol :sm="24" :lg="10">
        <div class="art-card h-96 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>待办事项</h4>
              <p>待处理 {{ todoCount }}</p>
            </div>
          </div>
          <ElScrollbar class="mt-3 h-[calc(100%-52px)]">
            <div
              v-for="item in todos"
              :key="item.title"
              class="flex-cb py-3 border-b border-g-300 last:border-b-0"
            >
              <div>
                <p class="text-sm text-g-800">{{ item.title }}</p>
                <p class="mt-1 text-xs text-g-500">{{ item.time }}</p>
              </div>
              <ElTag :type="item.type" effect="light">{{ item.status }}</ElTag>
            </div>
            <ElEmpty v-if="todos.length === 0" description="暂无待办事项" :image-size="80" />
          </ElScrollbar>
        </div>
      </ElCol>
    </ElRow>

    <ElRow :gutter="20">
      <ElCol :sm="24" :lg="12">
        <div class="art-card h-105 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>本周个人操作</h4>
              <p>当前账号操作趋势</p>
            </div>
          </div>
          <ArtBarChart
            height="calc(100% - 40px)"
            :data="operationData"
            :xAxisData="weekDays"
            :showAxisLine="false"
          />
        </div>
      </ElCol>
      <ElCol :sm="24" :lg="12">
        <div class="art-card h-105 p-5 mb-5 max-sm:mb-4">
          <div class="art-card-header">
            <div class="title">
              <h4>商户消息</h4>
              <p>近期个人操作动态</p>
            </div>
          </div>
          <ElScrollbar class="mt-3 h-[calc(100%-52px)]">
            <div
              v-for="item in activities"
              :key="`${item.title}-${item.time}`"
              class="flex items-start gap-3 py-3 border-b border-g-300 last:border-b-0"
            >
              <div class="size-9 rounded-lg flex-cc bg-theme/10">
                <ArtSvgIcon :icon="item.icon" class="text-theme" />
              </div>
              <div class="min-w-0 flex-1">
                <div class="flex-cb gap-3">
                  <p class="text-sm text-g-800">{{ item.title }}</p>
                  <span class="shrink-0 text-xs text-g-500">{{ item.time }}</span>
                </div>
                <p class="mt-1 text-xs text-g-500">{{ item.desc }}</p>
              </div>
            </div>
            <ElEmpty v-if="activities.length === 0" description="暂无操作动态" :image-size="80" />
          </ElScrollbar>
        </div>
      </ElCol>
    </ElRow>
  </div>
</template>

<script setup lang="ts">
  import { useRouter } from 'vue-router'
  import { storeToRefs } from 'pinia'
  import { useUserStore } from '@/store/modules/user'
  import { fetchWorkbench } from '@/api/dashboard'

  defineOptions({ name: 'DashboardWork' })

  interface WorkbenchTodo {
    title: string
    time: string
    status: string
    type: 'success' | 'warning' | 'info' | 'primary' | 'danger'
  }

  interface WorkbenchActivity {
    title: string
    desc: string
    time: string
    icon: string
  }

  interface WorkbenchData {
    summary: {
      todoCount: number
      messageCount: number
    }
    personalStats: Array<{ label: string; value: string }>
    todos: WorkbenchTodo[]
    operation: {
      xAxis: string[]
      data: number[]
    }
    activities: WorkbenchActivity[]
  }

  const defaultWorkbench: WorkbenchData = {
    summary: {
      todoCount: 0,
      messageCount: 0
    },
    personalStats: [
      { label: '本周登录', value: '0 次' },
      { label: '本周操作', value: '0 次' },
      { label: '今日操作', value: '0 次' }
    ],
    todos: [],
    operation: {
      xAxis: ['周一', '周二', '周三', '周四', '周五', '周六', '周日'],
      data: [0, 0, 0, 0, 0, 0, 0]
    },
    activities: []
  }

  const router = useRouter()
  const userStore = useUserStore()
  const { getUserInfo } = storeToRefs(userStore)
  const workbench = ref<WorkbenchData>(defaultWorkbench)

  const username = computed(() => getUserInfo.value.realname || getUserInfo.value.username || '管理员')
  const todoCount = computed(() => workbench.value.summary.todoCount)
  const messageCount = computed(() => workbench.value.summary.messageCount)

  const personalStats = computed(() => workbench.value.personalStats)

  const quickActions = [
    { label: '用户管理', desc: '维护后台账号', icon: 'ri:user-line', path: '/system/user' },
    { label: '商户列表', desc: '查看租户状态', icon: 'ri:store-line', path: '/mch/mch-info' },
    { label: '商户消息', desc: '发布平台消息', icon: 'ri:notification-3-line', path: '/mch/mch-message' },
    { label: '附件管理', desc: '管理上传资源', icon: 'ri:file-cloud-line', path: '/safeguard/attachment' },
    { label: '数据字典', desc: '配置基础字典', icon: 'ri:database-2-line', path: '/safeguard/dict' },
    { label: '定时任务', desc: '查看计划任务', icon: 'ri:time-line', path: '/tool/crontab' },
    { label: '菜单管理', desc: '维护权限菜单', icon: 'ri:menu-line', path: '/system/menu' },
    { label: '操作日志', desc: '审计后台操作', icon: 'ri:shield-keyhole-line', path: '/safeguard/oper-log' }
  ]

  const todos = computed(() => workbench.value.todos)

  const weekDays = computed(() => workbench.value.operation.xAxis)
  const operationData = computed(() => workbench.value.operation.data)
  const activities = computed(() => workbench.value.activities)

  const loadWorkbench = async () => {
    const data = await fetchWorkbench()
    workbench.value = {
      ...defaultWorkbench,
      ...data,
      summary: {
        ...defaultWorkbench.summary,
        ...(data?.summary || {})
      },
      operation: {
        ...defaultWorkbench.operation,
        ...(data?.operation || {})
      }
    }
  }

  const goPage = (path: string) => {
    router.push(path)
  }

  onMounted(() => {
    loadWorkbench()
  })
</script>
