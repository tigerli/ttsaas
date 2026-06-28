<template>
  <div class="art-full-height">
    <TableSearch v-model="searchForm" @search="handleSearch" @reset="resetSearchParams" />

    <ElCard class="art-table-card" shadow="never">
      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton
              v-permission="'mch:login-log:delete'"
              :disabled="selectedRows.length === 0"
              @click="deleteSelectedRows(api.delete, refreshData)"
              v-ripple
            >
              <template #icon>
                <ArtSvgIcon icon="ri:delete-bin-5-line" />
              </template>
              删除
            </ElButton>
          </ElSpace>
        </template>
      </ArtTableHeader>

      <ArtTable
        rowKey="id"
        :loading="loading"
        :data="data"
        :columns="columns"
        :pagination="pagination"
        @sort-change="handleSortChange"
        @selection-change="handleSelectionChange"
        @pagination:size-change="handleSizeChange"
        @pagination:current-change="handleCurrentChange"
      >
        <template #status="{ row }">
          <ElTag v-if="row.status == 1" type="success">成功</ElTag>
          <ElTag v-else type="danger">失败</ElTag>
        </template>
        <template #operation="{ row }">
          <div class="flex">
            <SaButton
              v-permission="'mch:login-log:delete'"
              type="error"
              @click="deleteRow(row, api.delete, refreshData)"
            />
          </div>
        </template>
      </ArtTable>
    </ElCard>
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import { useSaiAdmin } from '@/composables/useSaiAdmin'
  import api from '../api/mch-login-log'
  import TableSearch from './modules/table-search.vue'

  const searchForm = ref({
    mch_no: undefined,
    username: undefined,
    ip: undefined,
    status: undefined,
    login_time: undefined,
    orderField: 'login_time',
    orderType: 'desc'
  })

  const handleSearch = (params: Record<string, any>) => {
    Object.assign(searchParams, params)
    getData()
  }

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
      apiParams: {
        ...searchForm.value
      },
      columnsFactory: () => [
        { type: 'selection' },
        { prop: 'id', label: '编号', width: 90, align: 'center' },
        { prop: 'mch_no', label: '商户号', minWidth: 150 },
        { prop: 'username', label: '登录用户', minWidth: 120 },
        { prop: 'status', label: '登录状态', width: 100, useSlot: true },
        { prop: 'ip', label: '登录IP', minWidth: 130 },
        { prop: 'ip_location', label: '登录地点', minWidth: 150, showOverflowTooltip: true },
        { prop: 'os', label: '操作系统', minWidth: 110 },
        { prop: 'browser', label: '浏览器', minWidth: 110 },
        { prop: 'message', label: '登录信息', minWidth: 160, showOverflowTooltip: true },
        { prop: 'login_time', label: '登录时间', width: 180, sortable: true },
        { prop: 'operation', label: '操作', width: 80, fixed: 'right' as const, useSlot: true }
      ]
    }
  })

  const { deleteRow, deleteSelectedRows, selectedRows, handleSelectionChange } = useSaiAdmin()
</script>
