<template>
  <div class="test-app-page">
    <ElCard class="art-table-card" shadow="never">
      <template #header>
        <div class="card-header">
          <div>
            <div class="title">测试应用</div>
            <div class="desc">用于验证商户应用授权、菜单和接口权限。</div>
          </div>
          <ElTag type="info">商户号：{{ overview?.mch_no || "-" }}</ElTag>
        </div>
      </template>

      <ElSkeleton :loading="loading" animated>
        <div class="summary-grid">
          <div v-for="item in overview?.summary || []" :key="item.label" class="summary-item">
            <div class="summary-label">{{ item.label }}</div>
            <div class="summary-value">
              {{ item.value }}
              <span>{{ item.unit }}</span>
            </div>
          </div>
        </div>

        <ElTable :data="overview?.records || []" border class="mt-4">
          <ElTableColumn prop="id" label="ID" width="90" />
          <ElTableColumn prop="name" label="名称" min-width="180" />
          <ElTableColumn prop="status" label="状态" width="120">
            <template #default="{ row }">
              <ElTag :type="row.status === '正常' ? 'success' : row.status === '待处理' ? 'warning' : 'info'">
                {{ row.status }}
              </ElTag>
            </template>
          </ElTableColumn>
          <ElTableColumn prop="create_time" label="创建时间" width="180" />
        </ElTable>
      </ElSkeleton>
    </ElCard>
  </div>
</template>

<script setup lang="ts">
  import { ElMessage } from "element-plus";
  import api, { type TestAppOverview } from "@/api/plugin/test-app";

  defineOptions({ name: "TestAppOverview" });

  const loading = ref(false);
  const overview = ref<TestAppOverview | null>(null);

  const loadData = async () => {
    loading.value = true;
    try {
      overview.value = await api.overview();
    } catch (error) {
      ElMessage.error("获取测试应用数据失败");
    } finally {
      loading.value = false;
    }
  };

  onMounted(loadData);
</script>

<style scoped>
  .test-app-page {
    height: 100%;
  }

  .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .title {
    font-size: 16px;
    font-weight: 600;
    color: var(--art-text-gray-900);
  }

  .desc {
    margin-top: 6px;
    font-size: 13px;
    color: var(--art-text-gray-500);
  }

  .summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
  }

  .summary-item {
    padding: 18px;
    border: 1px solid var(--art-border-color);
    border-radius: 6px;
    background: var(--art-main-bg-color);
  }

  .summary-label {
    font-size: 13px;
    color: var(--art-text-gray-600);
  }

  .summary-value {
    margin-top: 10px;
    font-size: 26px;
    font-weight: 600;
    line-height: 1;
    color: var(--art-text-gray-900);
  }

  .summary-value span {
    margin-left: 4px;
    font-size: 13px;
    font-weight: 400;
    color: var(--art-text-gray-500);
  }

  @media (max-width: 768px) {
    .card-header {
      align-items: flex-start;
      flex-direction: column;
    }

    .summary-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
