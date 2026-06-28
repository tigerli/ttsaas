<template>
  <div class="art-full-height">
    <TableSearch v-model="searchForm" @search="handleSearch" @reset="resetSearchParams" />

    <ElCard class="art-table-card" shadow="never">
      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton
              v-permission="'mch:oper-log:delete'"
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
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton type="success" tool-tip="请求参数" @click="handleParams(row)" />
            <SaButton
              v-permission="'mch:oper-log:delete'"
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
  import { ElMessageBox } from 'element-plus'
  import api from '../api/mch-oper-log'
  import TableSearch from './modules/table-search.vue'

  const searchForm = ref({
    mch_no: undefined,
    username: undefined,
    service_name: undefined,
    router: undefined,
    ip: undefined,
    create_time: undefined,
    orderField: 'create_time',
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
        { prop: 'username', label: '操作用户', minWidth: 120 },
        { prop: 'service_name', label: '业务名称', minWidth: 130 },
        { prop: 'method', label: '请求方式', width: 100 },
        { prop: 'router', label: '路由', minWidth: 220, showOverflowTooltip: true },
        { prop: 'ip', label: '操作IP', minWidth: 130 },
        { prop: 'ip_location', label: '操作地点', minWidth: 150, showOverflowTooltip: true },
        { prop: 'create_time', label: '操作时间', width: 180, sortable: true },
        { prop: 'operation', label: '操作', width: 110, fixed: 'right' as const, useSlot: true }
      ]
    }
  })

  const { deleteRow, deleteSelectedRows, selectedRows, handleSelectionChange } = useSaiAdmin()

  const handleParams = (row: any) => {
    let formattedData = row.request_data || ''
    if (row.request_data) {
      try {
        const parsedData =
          typeof row.request_data === 'string' ? JSON.parse(row.request_data) : row.request_data
        formattedData = JSON.stringify(parsedData, null, 2)
      } catch {
        formattedData = row.request_data
      }
    }

    ElMessageBox({
      title: '请求参数',
      message: h(
        'div',
        {
          style: {
            maxHeight: '400px',
            minWidth: '420px',
            overflow: 'auto',
            backgroundColor: '#f5f5f5',
            padding: '16px',
            borderRadius: '4px'
          }
        },
        [
          h(
            'pre',
            {
              style: {
                margin: 0,
                fontFamily: 'Consolas, Monaco, "Courier New", monospace',
                fontSize: '14px',
                lineHeight: '1.5',
                color: '#333'
              }
            },
            formattedData || '-'
          )
        ]
      ),
      callback: () => {}
    })
  }
</script>
