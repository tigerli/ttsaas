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
        <span class="panel-subtitle">{{ noticeList.length }} 条未读消息</span>
      </div>
      <ArtIconButton icon="ri:mail-check-line" class="header-action" @click="markAllRead" />
    </div>

    <div class="message-list">
      <div
        v-for="item in noticeList"
        :key="item.id"
        class="message-item"
        :class="{ important: Number(item.level) === 2 }"
        @click="markRead(item)"
      >
        <div class="message-avatar" :class="Number(item.level) === 2 ? 'important' : 'normal'">
          {{ item.type === 2 ? '业' : '系' }}
        </div>
        <div class="message-body">
          <div class="message-title-row">
            <h4>{{ item.title }}</h4>
            <span class="unread-dot"></span>
          </div>
          <p>{{ item.content || '暂无消息内容' }}</p>
          <span class="message-time">{{ item.publish_time || item.create_time || '-' }}</span>
        </div>
      </div>

      <ElEmpty v-if="noticeList.length === 0" description="暂无通知" :image-size="86" />
    </div>

    <div class="panel-footer">
      <ElButton text @click="clearLocal">清空</ElButton>
      <ElButton type="primary" @click="viewAll">查看所有消息</ElButton>
    </div>
  </div>
</template>

<script setup lang="ts">
  import { ref, watch, onMounted } from 'vue'
  import { useRouter } from 'vue-router'
  import messageApi from '@/api/message'

  defineOptions({ name: 'ArtNotification' })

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
  const noticeList = ref<Record<string, any>[]>([])

  const loadNotices = async () => {
    try {
      const data = await messageApi.unreadPopup(6)
      noticeList.value = data || []
      emit('update:count', noticeList.value.length)
    } catch (error) {
      noticeList.value = []
      emit('update:count', 0)
    }
  }

  const markRead = async (item: Record<string, any>) => {
    await messageApi.markRead(item.id)
    noticeList.value = noticeList.value.filter((notice) => notice.id !== item.id)
    emit('update:count', noticeList.value.length)
    emit('update:value', false)
    router.push('/message/message')
  }

  const markAllRead = async () => {
    await Promise.all(noticeList.value.map((item) => messageApi.markRead(item.id)))
    noticeList.value = []
    emit('update:count', 0)
  }

  const clearLocal = () => {
    noticeList.value = []
    emit('update:count', 0)
  }

  const viewAll = () => {
    emit('update:value', false)
    router.push('/message/message')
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
    cursor: pointer;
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
    font-size: 14px;
    font-weight: 600;
    color: var(--el-color-primary);
    border-radius: 8px;
    background: var(--el-color-primary-light-9);
  }

  .message-avatar.important {
    color: var(--el-color-warning);
    background: var(--el-color-warning-light-9);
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
    display: -webkit-box;
    margin: 4px 0 6px;
    overflow: hidden;
    font-size: 12px;
    line-height: 1.45;
    color: var(--art-text-gray-600);
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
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
