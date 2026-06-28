<template>
  <ElDrawer v-model="visible" title="备份分卷" size="620px" append-to-body>
    <ElTable :data="parts" border>
      <ElTableColumn prop="part_no" label="序号" width="80" />
      <ElTableColumn prop="file_name" label="文件名" min-width="260" show-overflow-tooltip />
      <ElTableColumn label="大小" width="120">
        <template #default="{ row }">{{ formatSize(row.file_size) }}</template>
      </ElTableColumn>
      <ElTableColumn label="操作" width="90">
        <template #default="{ row }">
          <ElButton link type="primary" @click="downloadPart(row)">下载</ElButton>
        </template>
      </ElTableColumn>
    </ElTable>
  </ElDrawer>
</template>

<script setup lang="ts">
  import api from '@/api/safeguard/database-backup'

  const visible = defineModel<boolean>({ default: false })
  const parts = ref<any[]>([])

  const open = async (backupId: number) => {
    parts.value = await api.parts({ backup_id: backupId })
    visible.value = true
  }

  const downloadPart = async (row: any) => {
    const blob = await api.download({ part_id: row.id })
    const url = URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = row.file_name
    link.click()
    URL.revokeObjectURL(url)
  }

  const formatSize = (value: number) => {
    const size = Number(value || 0)
    if (size >= 1024 * 1024) return `${(size / 1024 / 1024).toFixed(2)} MB`
    if (size >= 1024) return `${(size / 1024).toFixed(2)} KB`
    return `${size} B`
  }

  defineExpose({ open })
</script>
