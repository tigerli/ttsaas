<template>
  <ElDialog
    v-model="visible"
    :title="`${props.data?.mch_name || '商户'} - 应用授权`"
    width="980px"
    align-center
    class="mch-app-auth-dialog"
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <ElTable v-loading="loading" :data="apps" height="460" border empty-text="暂无应用">
      <ElTableColumn prop="app_name" label="应用" min-width="180" show-overflow-tooltip>
        <template #default="{ row }">
          <div class="app-cell">
            <ArtSvgIcon :icon="row.icon || 'ri:apps-2-line'" class="app-icon" />
            <div class="min-w-0">
              <div class="app-name">{{ row.app_name }}</div>
              <div class="app-code">{{ row.app_code }}</div>
            </div>
          </div>
        </template>
      </ElTableColumn>
      <ElTableColumn prop="status" label="授权" width="110" align="center">
        <template #default="{ row }">
          <ElSwitch
            v-model="row.auth_status"
            v-permission="'mch:app-auth:save'"
            :active-value="1"
            :inactive-value="0"
          />
        </template>
      </ElTableColumn>
      <ElTableColumn prop="start_time" label="开始时间" width="190">
        <template #default="{ row }">
          <ElDatePicker
            v-model="row.start_time"
            type="datetime"
            value-format="YYYY-MM-DD HH:mm:ss"
            placeholder="立即生效"
            clearable
            style="width: 165px"
          />
        </template>
      </ElTableColumn>
      <ElTableColumn prop="expire_time" label="到期时间" width="190">
        <template #default="{ row }">
          <ElDatePicker
            v-model="row.expire_time"
            type="datetime"
            value-format="YYYY-MM-DD HH:mm:ss"
            placeholder="长期有效"
            clearable
            style="width: 165px"
          />
        </template>
      </ElTableColumn>
      <ElTableColumn prop="auth_remark" label="备注" min-width="180">
        <template #default="{ row }">
          <ElInput v-model="row.auth_remark" placeholder="授权备注" clearable />
        </template>
      </ElTableColumn>
      <ElTableColumn prop="status" label="应用状态" width="100" align="center">
        <template #default="{ row }">
          <sa-dict :value="Number(row.status)" dict="data_status" render="tag" />
        </template>
      </ElTableColumn>
    </ElTable>

    <template #footer>
      <ElButton @click="handleClose">取消</ElButton>
      <ElButton v-permission="'mch:app-auth:save'" type="primary" :loading="submitting" @click="handleSubmit">
        保存
      </ElButton>
    </template>
  </ElDialog>
</template>

<script setup lang="ts">
  import api from '../../api/mch-info'
  import { ElMessage } from 'element-plus'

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
  const submitting = ref(false)
  const apps = ref<Record<string, any>[]>([])

  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  watch(
    () => props.modelValue,
    (newVal) => {
      if (newVal) loadApps()
    }
  )

  const loadApps = async () => {
    if (!props.data?.id) return
    loading.value = true
    try {
      const res = await api.appAuthList({ mch_id: props.data.id })
      apps.value = (res.apps || []).map((item: Record<string, any>) => ({
        ...item,
        auth_status: Number(item.auth_status || 0)
      }))
    } finally {
      loading.value = false
    }
  }

  const handleSubmit = async () => {
    if (!props.data?.id) return
    submitting.value = true
    try {
      await api.saveAppAuth({
        mch_id: props.data.id,
        items: apps.value.map((item) => ({
          app_id: item.id,
          status: Number(item.auth_status || 0),
          start_time: item.start_time || null,
          expire_time: item.expire_time || null,
          remark: item.auth_remark || null
        }))
      })
      ElMessage.success('保存成功')
      handleClose()
    } finally {
      submitting.value = false
    }
  }

  const handleClose = () => {
    visible.value = false
    apps.value = []
  }
</script>

<style scoped lang="scss">
  .app-cell {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .app-icon {
    width: 24px;
    height: 24px;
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
