<template>
  <ElDialog
    v-model="visible"
    :title="dialogType === 'add' ? '新增应用' : '编辑应用'"
    width="640px"
    align-center
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <ElForm ref="formRef" :model="formData" :rules="rules" label-width="100px">
      <ElFormItem label="应用名称" prop="app_name">
        <ElInput v-model="formData.app_name" placeholder="请输入应用名称" />
      </ElFormItem>
      <ElFormItem label="应用编码" prop="app_code">
        <ElInput v-model="formData.app_code" placeholder="如 basic、crm" />
      </ElFormItem>
      <ElFormItem label="图标" prop="icon">
        <sa-icon-picker v-model="formData.icon" />
      </ElFormItem>
      <ElFormItem label="排序" prop="sort">
        <ElInputNumber v-model="formData.sort" controls-position="right" class="w-full" />
      </ElFormItem>
      <ElFormItem label="状态" prop="status">
        <sa-radio v-model="formData.status" dict="data_status" />
      </ElFormItem>
      <ElFormItem label="说明" prop="description">
        <ElInput
          v-model="formData.description"
          type="textarea"
          :rows="4"
          placeholder="请输入应用说明"
        />
      </ElFormItem>
    </ElForm>

    <template #footer>
      <ElButton @click="handleClose">取消</ElButton>
      <ElButton type="primary" @click="handleSubmit">提交</ElButton>
    </template>
  </ElDialog>
</template>

<script setup lang="ts">
  import api from '../../api/mch-app'
  import { ElMessage } from 'element-plus'
  import type { FormInstance, FormRules } from 'element-plus'

  interface Props {
    modelValue: boolean
    dialogType: string
    data?: Record<string, any>
  }

  interface Emits {
    (e: 'update:modelValue', value: boolean): void
    (e: 'success'): void
  }

  const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    dialogType: 'add',
    data: undefined
  })
  const emit = defineEmits<Emits>()

  const formRef = ref<FormInstance>()
  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  const initialFormData = {
    id: null,
    app_name: '',
    app_code: '',
    icon: 'ri:apps-2-line',
    description: '',
    status: 1,
    sort: 100
  }
  const formData = reactive({ ...initialFormData })

  const rules = reactive<FormRules>({
    app_name: [{ required: true, message: '请输入应用名称', trigger: 'blur' }],
    app_code: [{ required: true, message: '请输入应用编码', trigger: 'blur' }]
  })

  watch(
    () => props.modelValue,
    (newVal) => {
      if (newVal) {
        Object.assign(formData, initialFormData, props.data || {})
      }
    }
  )

  const handleClose = () => {
    visible.value = false
    formRef.value?.resetFields()
  }

  const handleSubmit = async () => {
    if (!formRef.value) return
    await formRef.value.validate()
    if (props.dialogType === 'add') {
      await api.save(formData)
      ElMessage.success('新增成功')
    } else {
      await api.update(formData)
      ElMessage.success('修改成功')
    }
    emit('success')
    handleClose()
  }
</script>
