<template>
  <div class="art-full-height mch-profile-page">
    <div class="art-card profile-hero">
      <div class="merchant-mark">
        <ArtSvgIcon icon="ri:store-2-line" />
      </div>
      <div class="merchant-main">
        <div class="merchant-title">
          <h3>{{ profile.mch_name || "-" }}</h3>
          <ElTag :type="statusTag.type" effect="light">{{ statusTag.label }}</ElTag>
        </div>
        <div class="merchant-sub">
          <span>{{ profile.mch_short_name || "暂无简称" }}</span>
          <ElDivider direction="vertical" />
          <span>商户号：{{ profile.mch_no || "-" }}</span>
        </div>
      </div>
    </div>

    <ElRow :gutter="20">
      <ElCol :xs="24" :lg="16">
        <div class="art-card section-card">
          <div class="art-card-header">
            <div class="title">
              <h4>基础资料</h4>
              <p>当前登录商户的基础身份信息</p>
            </div>
          </div>
          <ElSkeleton :loading="loading" animated :rows="6">
            <ElDescriptions :column="2" border>
              <ElDescriptionsItem label="商户名称">{{ profile.mch_name || "-" }}</ElDescriptionsItem>
              <ElDescriptionsItem label="商户简称">{{ profile.mch_short_name || "-" }}</ElDescriptionsItem>
              <ElDescriptionsItem label="商户号">{{ profile.mch_no || "-" }}</ElDescriptionsItem>
              <ElDescriptionsItem label="商户类型">{{ typeLabel }}</ElDescriptionsItem>
              <ElDescriptionsItem label="创建时间">{{ profile.create_time || "-" }}</ElDescriptionsItem>
              <ElDescriptionsItem label="更新时间">{{ profile.update_time || "-" }}</ElDescriptionsItem>
              <ElDescriptionsItem label="备注" :span="2">
                {{ profile.remark || "-" }}
              </ElDescriptionsItem>
            </ElDescriptions>
          </ElSkeleton>
        </div>

        <div class="art-card section-card app-auth-section">
          <div class="art-card-header">
            <div class="title">
              <h4>授权应用</h4>
              <p>当前商户已开通的应用和有效期</p>
            </div>
          </div>
          <ElSkeleton :loading="appLoading" animated :rows="3">
            <ElEmpty v-if="appAuthList.length === 0" description="暂无授权应用" />
            <div v-else class="app-auth-list">
              <div
                v-for="item in appAuthList"
                :key="item.id"
                class="app-auth-card"
                :class="`is-${item.status_info.value}`"
              >
                <div class="app-icon-box">
                  <ArtSvgIcon :icon="item.icon || 'ri:apps-2-line'" />
                </div>
                <div class="app-auth-main">
                  <div class="app-auth-title">
                    <span>{{ item.app_name }}</span>
                    <ElTag :type="item.status_info.type" effect="light">
                      {{ item.status_info.label }}
                    </ElTag>
                  </div>
                  <ElTooltip
                    v-if="item.description"
                    :content="item.description"
                    placement="bottom"
                    effect="dark"
                  >
                    <div class="app-description">{{ item.description }}</div>
                  </ElTooltip>
                  <div v-else class="app-description is-empty">暂无简介</div>
                  <div class="app-meta-line">
                    <span>到期：{{ item.expire_label }}</span>
                  </div>
                </div>
              </div>
            </div>
          </ElSkeleton>
        </div>
      </ElCol>

      <ElCol :xs="24" :lg="8">
        <div class="art-card section-card">
          <div class="art-card-header">
            <div class="title">
              <h4>状态信息</h4>
              <p>商户可用状态由平台管理</p>
            </div>
          </div>
          <ElSkeleton :loading="loading" animated :rows="4">
            <div class="status-list">
              <div class="status-item">
                <span>当前状态</span>
                <ElTag :type="statusTag.type" effect="light">{{ statusTag.label }}</ElTag>
              </div>
              <div class="status-item">
                <span>到期时间</span>
                <strong>{{ profile.expire_label || "-" }}</strong>
              </div>
              <div class="status-item vertical" v-if="profile.disable_reason">
                <span>禁用原因</span>
                <p>{{ profile.disable_reason }}</p>
              </div>
            </div>
          </ElSkeleton>
        </div>

        <div class="art-card section-card">
          <div class="art-card-header">
            <div class="title">
              <h4>联系人</h4>
              <p>平台预留的商户联系人信息</p>
            </div>
          </div>
          <ElSkeleton :loading="loading" animated :rows="4">
            <div class="contact-list">
              <div class="contact-item">
                <ArtSvgIcon icon="ri:user-3-line" />
                <span>{{ profile.contact_name || "-" }}</span>
              </div>
              <div class="contact-item">
                <ArtSvgIcon icon="ri:phone-line" />
                <span>{{ profile.contact_tel || "-" }}</span>
              </div>
              <div class="contact-item">
                <ArtSvgIcon icon="ri:mail-line" />
                <span>{{ profile.contact_email || "-" }}</span>
              </div>
            </div>
          </ElSkeleton>
        </div>
      </ElCol>
    </ElRow>
  </div>
</template>

<script setup lang="ts">
  import ArtSvgIcon from "@/components/core/base/art-svg-icon/index.vue";
  import profileApi, { type MchAppAuth, type MchProfile } from "@/api/mch/profile";

  defineOptions({ name: "MchProfile" });

  const loading = ref(false);
  const appLoading = ref(false);
  const profile = ref<Partial<MchProfile>>({});
  const appAuthList = ref<MchAppAuth[]>([]);

  const typeLabel = computed(() => {
    return Number(profile.value.type) === 1 ? "普通商户" : "未知类型";
  });

  const statusTag = computed(() => {
    if (profile.value.is_expired) {
      return { label: "已到期", type: "warning" as const };
    }
    return Number(profile.value.state) === 1
      ? { label: "正常", type: "success" as const }
      : { label: "禁用", type: "danger" as const };
  });

  const loadProfile = async () => {
    loading.value = true;
    try {
      profile.value = await profileApi.profile();
    } finally {
      loading.value = false;
    }
  };

  const loadAppAuth = async () => {
    appLoading.value = true;
    try {
      appAuthList.value = await profileApi.appAuth();
    } finally {
      appLoading.value = false;
    }
  };

  onMounted(() => {
    loadProfile();
    loadAppAuth();
  });
</script>

<style lang="scss" scoped>
  .mch-profile-page {
    .profile-hero {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 22px 24px;
      margin-bottom: 20px;
    }

    .merchant-mark {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 52px;
      height: 52px;
      font-size: 24px;
      color: var(--el-color-primary);
      background: var(--el-color-primary-light-9);
      border: 1px solid var(--el-border-color-lighter);
      border-radius: 12px;
    }

    .merchant-main {
      min-width: 0;
      flex: 1;
    }

    .merchant-title {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 8px;

      h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--el-text-color-primary);
      }
    }

    .merchant-sub {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 4px;
      font-size: 13px;
      color: var(--el-text-color-secondary);
    }

    .section-card {
      padding: 20px;
      margin-bottom: 20px;
    }

    .status-list,
    .contact-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .status-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      min-height: 34px;
      font-size: 14px;
      color: var(--el-text-color-secondary);

      strong {
        color: var(--el-text-color-primary);
        font-weight: 500;
      }

      &.vertical {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;

        p {
          width: 100%;
          padding: 10px 12px;
          margin: 0;
          color: var(--el-text-color-primary);
          background: var(--el-fill-color-light);
          border-radius: 8px;
        }
      }
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 10px;
      min-height: 34px;
      font-size: 14px;
      color: var(--el-text-color-primary);

      .art-svg-icon {
        font-size: 18px;
        color: var(--el-text-color-secondary);
      }
    }

    .app-auth-section {
      margin-bottom: 20px;
    }

    .app-auth-list {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
      max-height: 220px;
      padding-right: 4px;
      overflow-y: auto;
    }

    .app-auth-card {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      min-height: 104px;
      padding: 16px;
      border: 1px solid var(--el-border-color-lighter);
      border-radius: 8px;
      background: var(--el-fill-color-blank);

      &.is-expired,
      &.is-disabled,
      &.is-app_disabled {
        background: var(--el-bg-color);
        border-color: var(--el-color-danger-light-8);
      }

      &.is-pending {
        background: var(--el-bg-color);
        border-color: var(--el-color-warning-light-8);
      }
    }

    .app-icon-box {
      display: flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 48px;
      width: 48px;
      height: 48px;
      margin-top: 2px;
      font-size: 24px;
      color: var(--el-color-primary);
      background: var(--el-fill-color-light);
      border-radius: 8px;
    }

    .app-auth-main {
      min-width: 0;
      flex: 1;
    }

    .app-auth-title {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 8px;

      span {
        overflow: hidden;
        font-size: 15px;
        font-weight: 600;
        color: var(--el-text-color-primary);
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      .el-tag {
        flex: 0 0 auto;
      }
    }

    .app-description {
      overflow: hidden;
      margin-bottom: 10px;
      font-size: 13px;
      line-height: 20px;
      color: var(--el-text-color-regular);
      text-overflow: ellipsis;
      white-space: nowrap;
      cursor: default;

      &.is-empty {
        color: var(--el-text-color-placeholder);
      }
    }

    .app-meta-line {
      display: flex;
      align-items: center;
      min-width: 0;
      overflow: hidden;
      font-size: 12px;
      color: var(--el-text-color-secondary);

      span {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
    }

    @media (max-width: 1200px) {
      .app-auth-list {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 768px) {
      .app-auth-list {
        grid-template-columns: 1fr;
      }
    }
  }
</style>
