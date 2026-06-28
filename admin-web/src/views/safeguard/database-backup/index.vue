<template>
  <div class="art-full-height">
    <TableSearch v-model="searchForm" @search="handleSearch" @reset="resetSearchParams" />

    <ElCard class="art-table-card" shadow="never">
      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton
              v-permission="'core:database:backup:create'"
              @click="showBackupDialog"
              v-ripple
            >
              <template #icon>
                <ArtSvgIcon icon="ri:add-fill" />
              </template>
              创建备份
            </ElButton>
          </ElSpace>
        </template>
      </ArtTableHeader>

      <ArtTable
        :loading="loading"
        :data="data"
        :columns="columns"
        :pagination="pagination"
        row-key="id"
        @sort-change="handleSortChange"
        @pagination:size-change="handleSizeChange"
        @pagination:current-change="handleCurrentChange"
      >
        <template #backup_type="{ row }">
          <ElTag :type="row.backup_type === 1 ? 'success' : 'info'">
            {{ row.backup_type === 1 ? '全量' : '选表' }}
          </ElTag>
        </template>
        <template #tables="{ row }">
          <ElTooltip :content="formatTables(row.tables)" placement="top" effect="dark">
            <span class="text-ellipsis">{{ tableSummary(row.tables) }}</span>
          </ElTooltip>
        </template>
        <template #size="{ row }">
          {{ formatSize(row.total_size) }}
        </template>
        <template #status="{ row }">
          <ElTag :type="statusMap[row.status]?.type || 'info'">
            {{ statusMap[row.status]?.label || '未知' }}
          </ElTag>
        </template>
        <template #remark="{ row }">
          <ElTooltip :disabled="!row.remark" :content="row.remark" placement="top" effect="dark">
            <span class="text-ellipsis">{{ row.remark || '-' }}</span>
          </ElTooltip>
        </template>
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton type="primary" icon="ri:file-list-3-line" tool-tip="分卷" @click="openParts(row)" />
            <SaButton
              v-permission="'core:database:backup:restore'"
              type="success"
              icon="ri:restart-line"
              tool-tip="恢复"
              @click="handleRestore(row)"
            />
            <SaButton
              v-permission="'core:database:backup:delete'"
              type="error"
              icon="ri:delete-bin-5-line"
              tool-tip="删除"
              @click="handleDelete(row)"
            />
          </div>
        </template>
      </ArtTable>
    </ElCard>

    <BackupDialog v-model="backupDialogVisible" @success="refreshData" />
    <PartsDrawer ref="partsDrawerRef" v-model="partsVisible" />
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import { ElMessage, ElMessageBox } from 'element-plus'
  import api from '@/api/safeguard/database-backup'
  import TableSearch from './modules/table-search.vue'
  import BackupDialog from './modules/backup-dialog.vue'
  import PartsDrawer from './modules/parts-drawer.vue'

  const searchForm = ref({
    backup_no: undefined,
    backup_type: undefined,
    status: undefined,
    remark: undefined,
    create_time: []
  })

  const statusMap: Record<number, { label: string; type: 'success' | 'danger' | 'warning' }> = {
    1: { label: '成功', type: 'success' },
    2: { label: '失败', type: 'danger' },
    3: { label: '已恢复', type: 'warning' }
  }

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
        { prop: 'backup_no', label: '备份编号', minWidth: 180 },
        { prop: 'database_name', label: '数据库', width: 150 },
        { prop: 'backup_type', label: '类型', width: 90, useSlot: true },
        { prop: 'tables', label: '备份表', minWidth: 180, useSlot: true },
        { prop: 'part_count', label: '分卷数', width: 90 },
        { prop: 'size', label: '总大小', width: 110, useSlot: true },
        { prop: 'status', label: '状态', width: 90, useSlot: true },
        { prop: 'remark', label: '备注', minWidth: 180, useSlot: true },
        { prop: 'created_name', label: '创建人', width: 110 },
        { prop: 'create_time', label: '创建时间', width: 170, sortable: true },
        { prop: 'operation', label: '操作', width: 150, fixed: 'right' as const, useSlot: true }
      ]
    }
  })

  const backupDialogVisible = ref(false)
  const partsVisible = ref(false)
  const partsDrawerRef = ref()

  const showBackupDialog = () => {
    backupDialogVisible.value = true
  }

  const openParts = (row: any) => {
    partsDrawerRef.value?.open(row.id)
  }

  const handleRestore = async (row: any) => {
    const { value } = await ElMessageBox.prompt(
      `恢复会覆盖当前数据库中的同名表数据。请输入 RESTORE 确认恢复 ${row.backup_no}`,
      '恢复备份',
      {
        confirmButtonText: '确认恢复',
        cancelButtonText: '取消',
        inputPattern: /^RESTORE$/,
        inputErrorMessage: '请输入 RESTORE'
      }
    )
    await api.restore({ backup_id: row.id, confirm: value })
    ElMessage.success('恢复成功')
    refreshData()
  }

  const handleDelete = async (row: any) => {
    await ElMessageBox.confirm(`确定删除备份 ${row.backup_no} 吗？对应分卷文件也会删除。`, '删除备份', {
      confirmButtonText: '删除',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await api.delete({ backup_id: row.id })
    ElMessage.success('删除成功')
    refreshData()
  }

  const parseTables = (value: string): string[] => {
    try {
      const tables = JSON.parse(value || '[]')
      return Array.isArray(tables) ? tables : []
    } catch {
      return []
    }
  }

  const formatTables = (value: string) => parseTables(value).join('、')

  const tableSummary = (value: string) => {
    const tables = parseTables(value)
    if (tables.length === 0) return '-'
    return `${tables.length} 张表`
  }

  const formatSize = (value: number) => {
    const size = Number(value || 0)
    if (size >= 1024 * 1024) return `${(size / 1024 / 1024).toFixed(2)} MB`
    if (size >= 1024) return `${(size / 1024).toFixed(2)} KB`
    return `${size} B`
  }
</script>

<style scoped>
  .text-ellipsis {
    display: block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
</style>
