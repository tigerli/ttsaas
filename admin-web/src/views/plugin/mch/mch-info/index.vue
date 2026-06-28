<template>
  <div class="art-full-height">
    <!-- 搜索面板 -->
    <TableSearch v-model="searchForm" @search="handleSearch" @reset="resetSearchParams" />

    <ElCard class="art-table-card" shadow="never">
      <!-- 表格头部 -->
      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton v-permission="'mch:MchInfo:mch:save'" @click="showDialog('add')" v-ripple>
              <template #icon>
                <ArtSvgIcon icon="ri:add-fill" />
              </template>
              新增
            </ElButton>
            <ElButton
              v-permission="'mch:MchInfo:mch:destroy'"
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

      <!-- 表格 -->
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
        <template #mch_name="{ row }">
          <el-button @click="showViewDialog('view', row)" text>
            {{ row.mch_name }}
          </el-button>
        </template>
        <!-- 操作列 -->
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton
              v-permission="'mch:MchInfo:mch:update'"
              type="secondary"
              @click="showDialog('edit', row)"
            />
            <SaButton
              v-permission="'mch:MchInfo:mch:destroy'"
              type="error"
              @click="deleteRow(row, api.delete, refreshData)"
            />
            <ElDropdown>
              <ArtIconButton
                icon="ri:more-2-fill"
                class="!size-8 bg-g-200 dark:bg-g-300/45 text-sm"
              />
              <template #dropdown>
                <ElDropdownMenu>
                  <ElDropdownItem>
                    <div
                      class="flex-c gap-2"
                      v-permission="'mch:MchInfo:mch:read'"
                      @click="showAdminDialog(row)"
                    >
                      <ArtSvgIcon icon="ri:user-star-line" />
                      <span>商户管理员</span>
                    </div>
                  </ElDropdownItem>
                  <ElDropdownItem>
                    <div
                      class="flex-c gap-2"
                      v-permission="'mch:app-auth:read'"
                      @click="showAppAuthDialog(row)"
                    >
                      <ArtSvgIcon icon="ri:apps-2-line" />
                      <span>应用授权</span>
                    </div>
                  </ElDropdownItem>
                </ElDropdownMenu>
              </template>
            </ElDropdown>
          </div>
        </template>
      </ArtTable>
    </ElCard>

    <!-- 编辑弹窗 -->
    <EditDialog
      v-model="dialogVisible"
      :dialog-type="dialogType"
      :data="dialogData"
      @success="refreshData"
    />

    <!-- 查看详情 -->
    <ViewDialog v-model="viewDialogVisible" :dialog-type="dialogType" :data="viewDialogData" />

    <!-- 商户管理员 -->
    <AdminUsersDialog v-model="adminDialogVisible" :data="adminDialogData" />

    <!-- 应用授权 -->
    <AppAuthDialog v-model="appAuthDialogVisible" :data="appAuthDialogData" />
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import { useSaiAdmin } from '@/composables/useSaiAdmin'
  import api from '../api/mch-info'
  import TableSearch from './modules/table-search.vue'
  import EditDialog from './modules/edit-dialog.vue'
  import ViewDialog from './modules/view-dialog.vue'
  import AdminUsersDialog from './modules/admin-users-dialog.vue'
  import AppAuthDialog from './modules/app-auth-dialog.vue'

  // 搜索表单
  const searchForm = ref({
    mch_name: undefined,
    mch_short_name: undefined,
    type: undefined,
    mch_status: undefined,
    contact_name: undefined
  })

  // 搜索处理
  const handleSearch = (params: Record<string, any>) => {
    Object.assign(searchParams, params)
    getData()
  }

  // 表格配置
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
        { prop: 'mch_name', label: '商户名称', useSlot: true },
        { prop: 'login_username', label: '登录名', width: 140 },
        { prop: 'mch_no', label: '商户号' },
        { prop: 'mch_status', label: '商户状态', saiType: 'dict', saiDict: 'mch_status' },
        { prop: 'expire_time', label: '到期时间', width: 180 },
        { prop: 'type', label: '商户类型', saiType: 'dict', saiDict: 'mch_type' },
        { prop: 'operation', label: '操作', width: 140, fixed: 'right', useSlot: true }
      ]
    }
  })

  // 编辑配置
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

  // 查看详情
  const {
    showDialog: showViewDialog,
    dialogVisible: viewDialogVisible,
    dialogData: viewDialogData
  } = useSaiAdmin()

  // 商户管理员
  const adminDialogVisible = ref(false)
  const adminDialogData = ref<Record<string, any>>()
  const showAdminDialog = (row: Record<string, any>) => {
    adminDialogData.value = row
    adminDialogVisible.value = true
  }

  // 应用授权
  const appAuthDialogVisible = ref(false)
  const appAuthDialogData = ref<Record<string, any>>()
  const showAppAuthDialog = (row: Record<string, any>) => {
    appAuthDialogData.value = row
    appAuthDialogVisible.value = true
  }
</script>
