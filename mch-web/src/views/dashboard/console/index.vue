<!-- 商户工作台 -->
<template>
  <div class="art-full-height">
    <ElRow :gutter="20" class="mb-4">
      <ElCol :xs="24" :sm="12" :lg="6">
        <div class="art-card stat-card">
          <div class="stat-content">
            <div class="stat-icon primary">
              <ArtSvgIcon icon="ri:store-2-line" />
            </div>
            <div class="stat-info">
              <div class="stat-label">租户状态</div>
              <div class="stat-value">{{ statData.tenant_status }}</div>
            </div>
          </div>
        </div>
      </ElCol>
      <ElCol :xs="24" :sm="12" :lg="6">
        <div class="art-card stat-card">
          <div class="stat-content">
            <div class="stat-icon success">
              <ArtSvgIcon icon="ri:user-3-line" />
            </div>
            <div class="stat-info">
              <div class="stat-label">成员数量</div>
              <div class="stat-value">{{ statData.user_count }}</div>
            </div>
          </div>
        </div>
      </ElCol>
      <ElCol :xs="24" :sm="12" :lg="6">
        <div class="art-card stat-card">
          <div class="stat-content">
            <div class="stat-icon warning">
              <ArtSvgIcon icon="ri:shield-user-line" />
            </div>
            <div class="stat-info">
              <div class="stat-label">角色数量</div>
              <div class="stat-value">{{ statData.role_count }}</div>
            </div>
          </div>
        </div>
      </ElCol>
      <ElCol :xs="24" :sm="12" :lg="6">
        <div class="art-card stat-card">
          <div class="stat-content">
            <div class="stat-icon info">
              <ArtSvgIcon icon="ri:notification-3-line" />
            </div>
            <div class="stat-info">
              <div class="stat-label">未读消息</div>
              <div class="stat-value">{{ statData.unread_count }}</div>
            </div>
          </div>
        </div>
      </ElCol>
    </ElRow>

    <div class="art-card p-5">
      <div class="art-card-header">
        <div class="title">
          <h4>快捷入口</h4>
          <p>请选择左侧菜单开始管理成员和角色</p>
        </div>
      </div>
      <ElEmpty description="请选择左侧菜单开始管理成员和角色" />
    </div>
  </div>
</template>

<script setup lang="ts">
  import { useCommon } from '@/hooks/core/useCommon'
  import ArtSvgIcon from '@/components/core/base/art-svg-icon/index.vue'
  import dashboardApi from '@/api/dashboard'

  defineOptions({ name: 'Console' })

  const { scrollToTop } = useCommon()
  scrollToTop()

  const statData = ref({
    tenant_status: '正常',
    user_count: 0,
    role_count: 0,
    unread_count: 0
  })

  onMounted(async () => {
    statData.value = {
      ...statData.value,
      ...(await dashboardApi.numCount())
    }
  })
</script>

<style lang="scss" scoped>
  .stat-card {
    height: 112px;
    padding: 20px;
    margin-bottom: 20px;

    .stat-content {
      display: flex;
      align-items: center;
      gap: 16px;

      .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: var(--el-fill-color-light);
        color: var(--el-color-primary);
        border: 1px solid var(--el-border-color-lighter);

        &.primary {
          background: var(--el-color-primary-light-9);
          color: var(--el-color-primary);
        }

        &.success {
          background: rgba(19, 222, 185, 0.1);
          color: #10a99a;
        }

        &.warning {
          background: rgba(255, 171, 0, 0.1);
          color: #d99000;
        }

        &.info {
          background: rgba(93, 135, 255, 0.1);
          color: #5d87ff;
        }
      }

      .stat-info {
        flex: 1;

        .stat-label {
          font-size: 13px;
          color: var(--el-text-color-secondary);
          margin-bottom: 6px;
        }

        .stat-value {
          font-size: 24px;
          font-weight: 600;
          line-height: 1;
          color: var(--el-text-color-primary);
        }
      }
    }
  }
</style>
