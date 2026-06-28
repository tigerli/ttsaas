<template>
  <div class="art-full-height">
    <ElCard class="art-table-card" shadow="never">
      <ElForm :model="searchForm" inline class="mb-4">
        <ElFormItem label="应用名称">
          <ElInput v-model="searchForm.app_name" placeholder="请输入" clearable style="width: 180px" />
        </ElFormItem>
        <ElFormItem label="应用编码">
          <ElInput v-model="searchForm.app_code" placeholder="请输入" clearable style="width: 180px" />
        </ElFormItem>
        <ElFormItem label="状态">
          <sa-select v-model="searchForm.status" dict="data_status" clearable style="width: 140px" />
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

      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton v-permission="'mch:app:save'" @click="showDialog('add')" v-ripple>
              <template #icon>
                <ArtSvgIcon icon="ri:add-fill" />
              </template>
              新增
            </ElButton>
            <ElButton
              v-permission="'mch:app:destroy'"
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
        ref="tableRef"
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
        <template #app="{ row }">
          <div class="app-info">
            <ArtSvgIcon :icon="row.icon || 'ri:apps-2-line'" class="app-icon" />
            <div class="min-w-0">
              <div class="app-name">{{ row.app_name }}</div>
              <div class="app-code">{{ row.app_code }}</div>
            </div>
          </div>
        </template>
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton v-permission="'mch:app:update'" type="secondary" @click="showDialog('edit', row)" />
            <SaButton v-permission="'mch:app:destroy'" type="error" @click="deleteRow(row, api.delete, refreshData)" />
            <ElDropdown>
              <ArtIconButton icon="ri:more-2-fill" class="!size-8 bg-g-200 dark:bg-g-300/45 text-sm" />
              <template #dropdown>
                <ElDropdownMenu>
                  <ElDropdownItem>
                    <div class="flex-c gap-2" v-permission="'mch:app:menu'" @click="showMenuDialog(row)">
                      <ArtSvgIcon icon="ri:menu-2-line" />
                      <span>绑定菜单</span>
                    </div>
                  </ElDropdownItem>
                </ElDropdownMenu>
              </template>
            </ElDropdown>
          </div>
        </template>
      </ArtTable>
    </ElCard>

    <EditDialog
      v-model="dialogVisible"
      :dialog-type="dialogType"
      :data="dialogData"
      @success="refreshData"
    />
    <MenuBindDialog v-model="menuDialogVisible" :data="menuDialogData" />
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import { useSaiAdmin } from '@/composables/useSaiAdmin'
  import api from '../api/mch-app'
  import EditDialog from './modules/edit-dialog.vue'
  import MenuBindDialog from './modules/menu-bind-dialog.vue'

  const searchForm = ref({
    app_name: undefined,
    app_code: undefined,
    status: undefined
  })

  const handleSearch = () => {
    Object.assign(searchParams, searchForm.value)
    getData()
  }

  const handleReset = () => {
    searchForm.value = {
      app_name: undefined,
      app_code: undefined,
      status: undefined
    }
    resetSearchParams()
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
      columnsFactory: () => [
        { type: 'selection' },
        { prop: 'app', label: '应用', minWidth: 220, useSlot: true },
        { prop: 'description', label: '说明', minWidth: 220, showOverflowTooltip: true },
        { prop: 'sort', label: '排序', width: 90 },
        { prop: 'status', label: '状态', saiType: 'dict', saiDict: 'data_status', width: 90 },
        { prop: 'create_time', label: '创建时间', width: 170 },
        { prop: 'operation', label: '操作', width: 140, fixed: 'right', useSlot: true }
      ]
    }
  })

  const {
    dialogType,
    dialogVisible,
    dialogData,
    showDialog,
    deleteRow,
    deleteSelectedRows,
    handleSelectionChange,
    selectedRows
  } = useSaiAdmin()

  const menuDialogVisible = ref(false)
  const menuDialogData = ref<Record<string, any>>()

  const showMenuDialog = (row: Record<string, any>) => {
    menuDialogData.value = row
    menuDialogVisible.value = true
  }
</script>

<style scoped lang="scss">
  .app-info {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .app-icon {
    flex: 0 0 auto;
    width: 28px;
    height: 28px;
    color: var(--el-color-primary);
  }

  .app-name {
    font-weight: 500;
    color: var(--art-text-gray-900);
  }

  .app-code {
    margin-top: 2px;
    font-size: 12px;
    color: var(--art-text-gray-500);
  }
</style>
