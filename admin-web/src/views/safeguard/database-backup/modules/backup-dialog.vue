<template>
  <el-dialog
    v-model="visible"
    title="创建数据库备份"
    width="720px"
    align-center
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <el-form ref="formRef" :model="formData" :rules="rules" label-width="110px">
      <el-form-item label="备份类型" prop="backup_type">
        <el-radio-group v-model="formData.backup_type">
          <el-radio-button :value="1">全量备份</el-radio-button>
          <el-radio-button :value="2">选表备份</el-radio-button>
        </el-radio-group>
      </el-form-item>
      <el-form-item v-if="formData.backup_type === 2" label="数据表" prop="tables">
        <el-select
          v-model="formData.tables"
          multiple
          filterable
          collapse-tags
          collapse-tags-tooltip
          placeholder="请选择要备份的数据表"
          class="w-full"
        >
          <el-option
            v-for="item in tableOptions"
            :key="item.value"
            :label="item.label"
            :value="item.value"
          />
        </el-select>
      </el-form-item>
      <el-form-item label="分卷大小" prop="part_size_mb">
        <el-input-number
          v-model="formData.part_size_mb"
          :min="1"
          :max="1024"
          :precision="0"
          controls-position="right"
        />
        <span class="ml-2 text-sm text-g-600">MB</span>
      </el-form-item>
      <el-form-item label="备注" prop="remark">
        <el-input
          v-model="formData.remark"
          type="textarea"
          :rows="3"
          maxlength="255"
          show-word-limit
          placeholder="请输入备份备注"
        />
      </el-form-item>
    </el-form>
    <template #footer>
      <el-button @click="handleClose">取消</el-button>
      <el-button type="primary" :loading="submitting" @click="handleSubmit">开始备份</el-button>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
  import { ElMessage } from 'element-plus'
  import type { FormInstance, FormRules } from 'element-plus'
  import api from '@/api/safeguard/database-backup'

  interface Emits {
    (e: 'success'): void
  }

  const visible = defineModel<boolean>({ default: false })
  const emit = defineEmits<Emits>()

  const formRef = ref<FormInstance>()
  const submitting = ref(false)
  const tableOptions = ref<Array<{ label: string; value: string }>>([])

  const initialFormData = {
    backup_type: 1,
    tables: [] as string[],
    part_size_mb: 5,
    remark: ''
  }
  const formData = reactive({ ...initialFormData })

  const rules = reactive<FormRules>({
    backup_type: [{ required: true, message: '请选择备份类型', trigger: 'change' }],
    tables: [
      {
        validator: (_rule, value, callback) => {
          if (formData.backup_type === 2 && (!Array.isArray(value) || value.length === 0)) {
            callback(new Error('请选择要备份的数据表'))
            return
          }
          callback()
        },
        trigger: 'change'
      }
    ],
    part_size_mb: [{ required: true, message: '请输入分卷大小', trigger: 'blur' }]
  })

  watch(visible, async (val) => {
    if (val) {
      Object.assign(formData, { ...initialFormData, tables: [] })
      tableOptions.value = await api.tables()
    }
  })

  const handleClose = () => {
    visible.value = false
    formRef.value?.resetFields()
  }

  const handleSubmit = async () => {
    if (!formRef.value) return
    await formRef.value.validate()
    submitting.value = true
    try {
      await api.create({
        tables: formData.backup_type === 1 ? ['*'] : formData.tables,
        part_size: formData.part_size_mb * 1024 * 1024,
        remark: formData.remark
      })
      ElMessage.success('备份成功')
      emit('success')
      handleClose()
    } finally {
      submitting.value = false
    }
  }
</script>
