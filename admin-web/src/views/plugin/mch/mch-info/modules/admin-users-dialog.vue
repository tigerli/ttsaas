<template>
  <ElDialog
    v-model="visible"
    :title="`${props.data?.mch_name || '商户'} - 管理员`"
    width="900px"
    align-center
    class="mch-admin-users-dialog"
    @close="handleClose"
  >
    <ElTable
      v-loading="loading"
      :data="adminUsers"
      height="420"
      border
      empty-text="暂无管理员"
    >
      <ElTableColumn prop="username" label="登录名" min-width="130" show-overflow-tooltip />
      <ElTableColumn prop="realname" label="姓名" min-width="100" show-overflow-tooltip>
        <template #default="{ row }">
          {{ row.realname || '-' }}
        </template>
      </ElTableColumn>
      <ElTableColumn prop="phone" label="手机号" min-width="120">
        <template #default="{ row }">
          {{ row.phone || '-' }}
        </template>
      </ElTableColumn>
      <ElTableColumn prop="email" label="邮箱" min-width="160" show-overflow-tooltip>
        <template #default="{ row }">
          {{ row.email || '-' }}
        </template>
      </ElTableColumn>
      <ElTableColumn prop="status" label="状态" width="90" align="center">
        <template #default="{ row }">
          <sa-dict :value="Number(row.status)" dict="data_status" render="tag" />
        </template>
      </ElTableColumn>
      <ElTableColumn prop="is_initial" label="初始管理员" width="110" align="center">
        <template #default="{ row }">
          <ElTag v-if="row.is_initial === 1" type="primary">是</ElTag>
          <span v-else>-</span>
        </template>
      </ElTableColumn>
      <ElTableColumn prop="role_names" label="角色" min-width="150" show-overflow-tooltip>
        <template #default="{ row }">
          {{ row.role_names || '-' }}
        </template>
      </ElTableColumn>
      <ElTableColumn prop="last_login_time" label="最后登录时间" width="170">
        <template #default="{ row }">
          {{ row.last_login_time || '-' }}
        </template>
      </ElTableColumn>
      <ElTableColumn prop="create_time" label="创建时间" width="170" />
    </ElTable>

    <div class="admin-users-pagination">
      <ElPagination
        v-model:current-page="pagination.page"
        v-model:page-size="pagination.limit"
        :page-sizes="[10, 20, 50, 100]"
        :total="pagination.total"
        layout="total, sizes, prev, pager, next, jumper"
        background
        @size-change="handleSizeChange"
        @current-change="handleCurrentChange"
      />
    </div>
  </ElDialog>
</template>

<script setup lang="ts">
  import api from '../../api/mch-info'

  interface Props {
    modelValue: boolean
    data?: Record<string, any>
  }

  interface Emits {
    (e: 'update:modelValue', value: boolean): void
  }

  const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    data: undefined
  })

  const emit = defineEmits<Emits>()

  const loading = ref(false)
  const adminUsers = ref<Record<string, any>[]>([])
  const pagination = reactive({
    page: 1,
    limit: 10,
    total: 0
  })

  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  watch(
    () => props.modelValue,
    (newVal) => {
      if (newVal) {
        pagination.page = 1
        loadAdminUsers()
      }
    }
  )

  const loadAdminUsers = async () => {
    if (!props.data?.id) return
    loading.value = true
    try {
      const data = await api.adminUsers({
        id: props.data.id,
        page: pagination.page,
        limit: pagination.limit
      })
      adminUsers.value = data.data || []
      pagination.total = data.total || 0
    } finally {
      loading.value = false
    }
  }

  const handleSizeChange = (size: number) => {
    pagination.limit = size
    pagination.page = 1
    loadAdminUsers()
  }

  const handleCurrentChange = (page: number) => {
    pagination.page = page
    loadAdminUsers()
  }

  const handleClose = () => {
    adminUsers.value = []
    pagination.page = 1
    pagination.total = 0
  }
</script>

<style scoped lang="scss">
  .admin-users-pagination {
    display: flex;
    justify-content: flex-end;
    padding-top: 16px;
  }
</style>
