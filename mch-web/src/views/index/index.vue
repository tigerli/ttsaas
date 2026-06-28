<!-- 布局容器 -->
<template>
  <div class="app-layout">
    <aside id="app-sidebar">
      <ArtSidebarMenu />
    </aside>

    <main id="app-main">
      <div id="app-header">
        <ArtHeaderBar />
      </div>
      <div id="app-content">
        <ArtPageContent />
      </div>
    </main>

    <div id="app-global">
      <ArtGlobalComponent />
    </div>

    <ElDialog
      v-model="messageDialogVisible"
      title="系统消息"
      width="680px"
      :close-on-click-modal="false"
      class="mch-message-dialog"
    >
      <div v-if="popupMessages.length" class="message-list">
        <div
          v-for="item in popupMessages"
          :key="item.id"
          class="message-item"
          :class="{ important: Number(item.level) === 2 }"
        >
          <div class="message-item__header">
            <div class="message-title">
              <ElTag size="small" :type="Number(item.level) === 2 ? 'warning' : 'info'">
                {{ Number(item.level) === 2 ? '重要' : '普通' }}
              </ElTag>
              <span>{{ item.title }}</span>
            </div>
            <span class="message-time">{{ item.publish_time || item.create_time || '-' }}</span>
          </div>
          <div class="message-content">{{ item.content || '-' }}</div>
        </div>
      </div>

      <template #footer>
        <ElButton @click="closeMessageDialog">稍后处理</ElButton>
        <ElButton @click="goMessagePage">查看全部</ElButton>
        <ElButton type="primary" :loading="markingRead" @click="markPopupRead">全部已读</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { ElMessage } from 'element-plus'
  import { useRouter } from 'vue-router'
  import messageApi from '@/api/message'

  defineOptions({ name: 'AppLayout' })

  const router = useRouter()
  const messageDialogVisible = ref(false)
  const popupMessages = ref<Record<string, any>[]>([])
  const markingRead = ref(false)

  const loadPopupMessages = async () => {
    try {
      const data = await messageApi.unreadPopup(5)
      popupMessages.value = data || []
      messageDialogVisible.value = popupMessages.value.length > 0
    } catch (error) {
      popupMessages.value = []
    }
  }

  const closeMessageDialog = () => {
    messageDialogVisible.value = false
  }

  const goMessagePage = () => {
    messageDialogVisible.value = false
    router.push('/message/message')
  }

  const markPopupRead = async () => {
    if (!popupMessages.value.length) {
      messageDialogVisible.value = false
      return
    }

    try {
      markingRead.value = true
      await Promise.all(popupMessages.value.map((item) => messageApi.markRead(item.id)))
      popupMessages.value = []
      messageDialogVisible.value = false
      ElMessage.success('消息已标记为已读')
    } finally {
      markingRead.value = false
    }
  }

  onMounted(() => {
    loadPopupMessages()
  })
</script>

<style lang="scss" scoped>
  @use './style';

  .message-list {
    max-height: 460px;
    overflow-y: auto;
  }

  .message-item {
    padding: 14px 16px;
    border: 1px solid var(--art-card-border);
    border-radius: 8px;

    & + .message-item {
      margin-top: 12px;
    }

    &.important {
      border-color: rgb(230 162 60 / 35%);
      background: rgb(230 162 60 / 6%);
    }
  }

  .message-item__header {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 10px;
  }

  .message-title {
    display: flex;
    gap: 8px;
    align-items: center;
    min-width: 0;
    font-weight: 500;
    color: var(--art-text-gray-900);

    span:last-child {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
  }

  .message-time {
    flex-shrink: 0;
    font-size: 12px;
    color: var(--art-text-gray-500);
  }

  .message-content {
    line-height: 1.7;
    color: var(--art-text-gray-700);
    white-space: pre-wrap;
  }
</style>
