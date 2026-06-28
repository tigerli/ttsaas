<template>
  <div class="art-full-height">
    <ElCard class="art-table-card" shadow="never">
      <ElForm :model="searchForm" inline class="mb-4">
        <ElFormItem label="消息标题">
          <ElInput v-model="searchForm.title" placeholder="请输入" clearable style="width: 220px" />
        </ElFormItem>
        <ElFormItem label="消息类型">
          <ElSelect v-model="searchForm.type" placeholder="请选择" clearable style="width: 140px">
            <ElOption label="系统通知" :value="1" />
            <ElOption label="业务消息" :value="2" />
          </ElSelect>
        </ElFormItem>
        <ElFormItem label="阅读状态">
          <ElSelect v-model="searchForm.read_state" placeholder="请选择" clearable style="width: 140px">
            <ElOption label="未读" :value="0" />
            <ElOption label="已读" :value="1" />
          </ElSelect>
        </ElFormItem>
        <ElFormItem>
          <ElButton type="primary" @click="handleSearch">
            <template #icon>
              <ArtSvgIcon icon="ri:search-line" />
            </template>
            搜索
          </ElButton>
          <ElButton @click="handleReset">
            <template #icon>
              <ArtSvgIcon icon="ri:refresh-line" />
            </template>
            重置
          </ElButton>
        </ElFormItem>
      </ElForm>

      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData" />

      <ArtTable
        ref="tableRef"
        rowKey="id"
        :loading="loading"
        :data="data"
        :columns="columns"
        :pagination="pagination"
        @sort-change="handleSortChange"
        @pagination:size-change="handleSizeChange"
        @pagination:current-change="handleCurrentChange"
      >
        <template #title="{ row }">
          <ElButton text @click="showViewDialog(row)">
            <ElBadge is-dot :hidden="row.read_state === 1" class="message-dot">
              {{ row.title }}
            </ElBadge>
          </ElButton>
        </template>
        <template #read_state="{ row }">
          <ElTag :type="row.read_state === 1 ? 'info' : 'warning'">
            {{ row.read_state === 1 ? '已读' : '未读' }}
          </ElTag>
        </template>
        <template #operation="{ row }">
          <SaButton type="primary" icon="ri:eye-line" @click="showViewDialog(row)" />
        </template>
      </ArtTable>
    </ElCard>

    <ElDialog
      v-model="viewDialogVisible"
      title="消息详情"
      width="720px"
      :close-on-click-modal="false"
    >
      <ElDescriptions :column="2" border>
        <ElDescriptionsItem label="消息标题" :span="2">
          {{ viewData.title || '-' }}
        </ElDescriptionsItem>
        <ElDescriptionsItem label="消息类型">
          <ElTag :type="viewData.type === 2 ? 'success' : 'primary'">
            {{ viewData.type === 2 ? '业务消息' : '系统通知' }}
          </ElTag>
        </ElDescriptionsItem>
        <ElDescriptionsItem label="消息级别">
          <ElTag :type="viewData.level === 2 ? 'warning' : 'info'">
            {{ viewData.level === 2 ? '重要' : '普通' }}
          </ElTag>
        </ElDescriptionsItem>
        <ElDescriptionsItem label="发布时间">
          {{ viewData.publish_time || viewData.create_time || '-' }}
        </ElDescriptionsItem>
        <ElDescriptionsItem label="过期时间">
          {{ viewData.expire_time || '长期有效' }}
        </ElDescriptionsItem>
        <ElDescriptionsItem label="消息内容" :span="2">
          <div class="message-content">{{ viewData.content || '-' }}</div>
        </ElDescriptionsItem>
      </ElDescriptions>

      <template #footer>
        <ElButton @click="viewDialogVisible = false">关闭</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import api from '@/api/message'
  import { ElMessage } from 'element-plus'

  const searchForm = ref({
    title: undefined,
    type: undefined,
    read_state: undefined
  })

  const handleSearch = () => {
    Object.assign(searchParams, searchForm.value)
    getData()
  }

  const handleReset = () => {
    searchForm.value = {
      title: undefined,
      type: undefined,
      read_state: undefined
    }
    resetSearchParams()
  }

  const formatType = (type: number) => (type === 2 ? '业务消息' : '系统通知')
  const formatLevel = (level: number) => (level === 2 ? '重要' : '普通')

  const {
    columns,
    columnChecks,
    data,
    loading,
    getData,
    searchParams,
    pagination,
    resetSearchParams,
    handleSortChange,
    handleSizeChange,
    handleCurrentChange,
    refreshData
  } = useTable({
    core: {
      apiFn: api.list,
      columnsFactory: () => [
        { prop: 'title', label: '消息标题', minWidth: 220, useSlot: true },
        {
          prop: 'type',
          label: '消息类型',
          width: 110,
          formatter: (row: any) => formatType(row.type)
        },
        {
          prop: 'level',
          label: '级别',
          width: 90,
          formatter: (row: any) => formatLevel(row.level)
        },
        { prop: 'read_state', label: '阅读状态', width: 100, useSlot: true },
        { prop: 'publish_time', label: '发布时间', width: 180 },
        { prop: 'operation', label: '操作', width: 100, fixed: 'right', useSlot: true }
      ]
    }
  })

  const viewDialogVisible = ref(false)
  const viewData = ref<Record<string, any>>({})

  const showViewDialog = async (row: Record<string, any>) => {
    try {
      const res = await api.read(row.id)
      viewData.value = res
      viewDialogVisible.value = true
      if (row.read_state !== 1) {
        await api.markRead(row.id)
        row.read_state = 1
      }
    } catch (error) {
      ElMessage.error('获取消息详情失败')
    }
  }
</script>

<style scoped>
  .message-dot {
    max-width: 100%;
  }

  .message-content {
    white-space: pre-wrap;
    line-height: 1.7;
  }
</style>
