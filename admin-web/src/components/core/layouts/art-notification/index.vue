<!-- 通知组件 -->
<template>
  <div
    class="art-notification-panel art-card-sm !shadow-xl"
    :style="{ transform: show ? 'scaleY(1)' : 'scaleY(0.9)', opacity: show ? 1 : 0 }"
    v-show="visible"
    @click.stop
  >
    <div class="panel-header">
      <div>
        <span class="panel-title">通知</span>
        <span class="panel-subtitle">{{ noticeList.length }} 条消息</span>
      </div>
      <ArtIconButton icon="ri:mail-check-line" class="header-action" @click="clearList" />
    </div>

    <div class="message-list">
      <div
        v-for="item in noticeList"
        :key="item.id"
        class="message-item"
        :class="{ unread: item.unread }"
      >
        <div class="message-avatar" :class="item.type">
          <ArtSvgIcon :icon="item.icon" />
        </div>
        <div class="message-body">
          <div class="message-title-row">
            <h4>{{ item.title }}</h4>
            <span v-if="item.unread" class="unread-dot"></span>
          </div>
          <p>{{ item.desc }}</p>
          <span class="message-time">{{ item.time || '-' }}</span>
        </div>
      </div>

      <ElEmpty v-if="noticeList.length === 0" description="暂无通知" :image-size="86" />
    </div>

    <div class="panel-footer">
      <ElButton text @click="clearList">清空</ElButton>
      <ElButton type="primary" @click="viewAll">查看所有消息</ElButton>
    </div>
  </div>
</template>

<script setup lang="ts">
  import { ref, watch, onMounted } from 'vue'
  import { useRouter } from 'vue-router'
  import { fetchWorkbench } from '@/api/dashboard'

  defineOptions({ name: 'ArtNotification' })

  interface NoticeItem {
    id: string
    title: string
    desc: string
    time: string
    type: 'info' | 'warning' | 'danger' | 'primary'
    icon: string
    unread: boolean
  }

  const props = defineProps<{
    value: boolean
  }>()

  const emit = defineEmits<{
    'update:value': [value: boolean]
    'update:count': [value: number]
  }>()

  const router = useRouter()
  const show = ref(false)
  const visible = ref(false)
  const noticeList = ref<NoticeItem[]>([])

  const loadNotices = async () => {
    try {
      const data = await fetchWorkbench()
      const todos = Array.isArray(data?.todos) ? data.todos : []
      const activities = Array.isArray(data?.activities) ? data.activities.slice(0, 3) : []

      noticeList.value = [
        ...todos.map((item: any, index: number) => ({
          id: `todo-${index}`,
          title: item.title || '待办提醒',
          desc: item.time || item.status || '请及时处理',
          time: item.status || '待处理',
          type: normalizeType(item.type),
          icon: getIconByType(item.type),
          unread: true
        })),
        ...activities.map((item: any, index: number) => ({
          id: `activity-${index}`,
          title: item.title || '后台操作',
          desc: item.desc || '-',
          time: item.time || '-',
          type: 'primary' as const,
          icon: item.icon || 'ri:history-line',
          unread: false
        }))
      ]
      emit('update:count', noticeList.value.filter((item) => item.unread).length)
    } catch (error) {
      noticeList.value = []
      emit('update:count', 0)
    }
  }

  const normalizeType = (type: string): NoticeItem['type'] => {
    if (['warning', 'danger', 'info'].includes(type)) return type as NoticeItem['type']
    return 'primary'
  }

  const getIconByType = (type: string) => {
    const iconMap: Record<string, string> = {
      warning: 'ri:alarm-warning-line',
      danger: 'ri:error-warning-line',
      info: 'ri:information-line'
    }
    return iconMap[type] || 'ri:notification-3-line'
  }

  const clearList = () => {
    noticeList.value = []
    emit('update:count', 0)
  }

  const viewAll = () => {
    emit('update:value', false)
    router.push('/dashboard/work')
  }

  const showNotice = (open: boolean) => {
    if (open) {
      visible.value = true
      loadNotices()
      setTimeout(() => {
        show.value = true
      }, 5)
    } else {
      show.value = false
      setTimeout(() => {
        visible.value = false
      }, 350)
    }
  }

  watch(
    () => props.value,
    (newValue) => {
      showNotice(newValue)
    }
  )

  onMounted(() => {
    loadNotices()
  })
</script>

<style scoped>
  @reference '@styles/core/tailwind.css';

  .art-notification-panel {
    @apply absolute top-14.5 right-5 w-[420px] max-w-[calc(100vw-32px)] overflow-hidden transition-all duration-300 origin-top will-change-[top,left] max-[640px]:top-[65px] max-[640px]:right-0 max-[640px]:w-full;
    background: var(--default-box-color);
  }

  .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 18px 14px;
    border-bottom: 1px solid var(--art-card-border);
  }

  .panel-title {
    display: block;
    font-size: 16px;
    font-weight: 600;
    color: var(--art-text-gray-900);
  }

  .panel-subtitle {
    display: block;
    margin-top: 4px;
    font-size: 12px;
    color: var(--art-text-gray-500);
  }

  .header-action {
    font-size: 16px;
  }

  .message-list {
    max-height: 392px;
    overflow-y: auto;
  }

  .message-item {
    display: flex;
    gap: 12px;
    padding: 14px 16px;
    border-bottom: 1px solid var(--art-card-border);
    cursor: default;
  }

  .message-item:hover {
    background: rgb(125 125 125 / 5%);
  }

  .message-avatar {
    display: flex;
    flex: 0 0 36px;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    font-size: 18px;
    color: var(--el-color-primary);
    border-radius: 8px;
    background: var(--el-color-primary-light-9);
  }

  .message-avatar.warning {
    color: var(--el-color-warning);
    background: var(--el-color-warning-light-9);
  }

  .message-avatar.danger {
    color: var(--el-color-danger);
    background: var(--el-color-danger-light-9);
  }

  .message-body {
    min-width: 0;
    flex: 1;
  }

  .message-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .message-title-row h4 {
    margin: 0;
    overflow: hidden;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.35;
    color: var(--art-text-gray-900);
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .message-body p {
    margin: 4px 0 6px;
    overflow: hidden;
    font-size: 12px;
    line-height: 1.45;
    color: var(--art-text-gray-600);
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .message-time {
    font-size: 12px;
    color: var(--art-text-gray-500);
  }

  .unread-dot {
    flex: 0 0 auto;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--el-color-primary);
  }

  .panel-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: var(--default-box-color);
  }
</style>
