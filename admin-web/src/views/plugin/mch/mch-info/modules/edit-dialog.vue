<template>
  <el-drawer
    v-model="visible"
    :title="dialogType === 'add' ? '新增商户信息表' : '编辑商户信息表'"
    :size="600"
    align-center
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <el-form ref="formRef" :model="formData" :rules="rules" label-width="120px">
      <el-row :gutter="20">
        <el-col :span="12">
          <el-form-item label="商户名称" prop="mch_name">
            <el-input v-model="formData.mch_name" placeholder="请输入商户名称" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="登录名" prop="login_username">
            <el-input
              v-model="formData.login_username"
              placeholder="请输入登录名"
              :disabled="dialogType === 'edit'"
            />
          </el-form-item>
        </el-col>
        <el-col :span="12" v-if="dialogType === 'add'">
          <el-form-item label="登录密码" prop="password">
            <el-input v-model="formData.password" placeholder="默认密码: 123456" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="联系人手机号" prop="contact_tel">
            <el-input v-model="formData.contact_tel" placeholder="请输入联系人手机号" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="商户简称" prop="mch_short_name">
            <el-input v-model="formData.mch_short_name" placeholder="请输入商户简称" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="联系人姓名" prop="contact_name">
            <el-input v-model="formData.contact_name" placeholder="请输入联系人姓名" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="联系人邮箱" prop="contact_email">
            <el-input v-model="formData.contact_email" placeholder="请输入联系人邮箱" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="商户状态" prop="mch_status">
            <sa-radio v-model="formData.mch_status" dict="mch_status" valueType="string" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="到期时间" prop="expire_time">
            <el-date-picker
              v-model="formData.expire_time"
              type="datetime"
              value-format="YYYY-MM-DD HH:mm:ss"
              placeholder="留空表示长期有效"
              clearable
            />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="商户类型" prop="type">
            <sa-radio v-model="formData.type" dict="mch_type" />
          </el-form-item>
        </el-col>
        <el-col :span="24">
          <el-form-item label="禁用原因" prop="disable_reason">
            <el-input
              v-model="formData.disable_reason"
              type="textarea"
              :rows="2"
              placeholder="商户停用时展示给商户端用户"
            />
          </el-form-item>
        </el-col>
        <el-col :span="24">
          <el-form-item label="商户备注" prop="remark">
            <el-input
              v-model="formData.remark"
              type="textarea"
              :rows="2"
              placeholder="请输入商户备注"
            />
          </el-form-item>
        </el-col>
        <el-divider content-position="left">修改账户信息</el-divider>
        <el-col :span="24">
          <el-form-item label="重置密码" prop="reset_pass">
            <div class="reset-pass-row">
              <el-checkbox v-model="formData.reset_pass" size="large" />
              <span class="reset-pass-tip">重置后密码为：123456</span>
            </div>
          </el-form-item>
        </el-col>
      </el-row>
    </el-form>
    <template #footer>
      <el-button @click="handleClose">取消</el-button>
      <el-button type="primary" @click="handleSubmit">提交</el-button>
    </template>
  </el-drawer>
</template>

<script setup lang="ts">
  import commonApi from '@/api/common'
  import api from '../../api/mch-info'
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
  const optionData = reactive({
    treeData: <any[]>[]
  })

  /**
   * 弹窗显示状态双向绑定
   */
  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  /**
   * 表单验证规则
   */
  const rules = reactive<FormRules>({
    mch_name: [{ required: true, message: '商户名称必需填写', trigger: 'blur' }],
    login_username: [{ required: true, message: '登录名必需填写', trigger: 'blur' }],
    contact_name: [{ required: true, message: '联系人姓名必需填写', trigger: 'blur' }],
    contact_tel: [{ required: true, message: '联系人手机号必需填写', trigger: 'blur' }],
    mch_short_name: [{ required: true, message: '商户简称必需填写', trigger: 'blur' }],
    type: [{ required: true, message: '类型必需填写', trigger: 'blur' }]
  })

  /**
   * 初始数据
   */
  const initialFormData = {
    id: null,
    mch_name: '',
    login_username: '',
    password: '',
    contact_name: '',
    contact_tel: '',
    mch_short_name: '',
    contact_email: '',
    state: 1,
    mch_status: 'normal',
    disable_type: '',
    expire_time: '',
    disable_reason: '',
    type: 1,
    remark: '',
    reset_pass: false
  }

  /**
   * 表单数据
   */
  const formData = reactive({ ...initialFormData })

  /**
   * 监听弹窗打开，初始化表单数据
   */
  watch(
    () => props.modelValue,
    (newVal) => {
      if (newVal) {
        initPage()
      }
    }
  )

  /**
   * 初始化页面数据
   */
  const initPage = async () => {
    // 先重置为初始值
    Object.assign(formData, initialFormData)
    // 如果有数据，则填充数据
    if (props.dialogType !== 'add' && props.data?.id) {
      await nextTick()
      initForm()
    }
  }

  /**
   * 初始化表单数据
   */
  const initForm = () => {
    if (props.data) {
      for (const key in formData) {
        if (props.data[key] != null && props.data[key] != undefined) {
          ;(formData as any)[key] = props.data[key]
        }
      }
      formData.state = Number(formData.state)
      formData.type = Number(formData.type)
      formData.mch_status = props.data.mch_status || resolveMerchantStatus(props.data)
    }
  }

  const resolveMerchantStatus = (row: Record<string, any>) => {
    if (Number(row.state) === 0) {
      if (row.disable_type === 'expired') return 'expired'
      if (row.disable_type === 'arrears') return 'arrears'
      return 'disabled'
    }
    if (row.expire_time && new Date(row.expire_time).getTime() <= Date.now()) {
      return 'expired'
    }
    return 'normal'
  }

  /**
   * 关闭弹窗并重置表单
   */
  const handleClose = () => {
    visible.value = false
    formRef.value?.resetFields()
  }

  /**
   * 提交表单
   */
  const handleSubmit = async () => {
    if (!formRef.value) return
    try {
      await formRef.value.validate()
      const payload = buildSubmitPayload()
      if (props.dialogType === 'add') {
        await api.save(payload)
        ElMessage.success('新增成功')
      } else {
        await api.update(payload)
        ElMessage.success('修改成功')
      }
      emit('success')
      handleClose()
    } catch (error) {
      console.log('表单验证失败:', error)
    }
  }

  const buildSubmitPayload = () => ({
    id: formData.id,
    mch_name: formData.mch_name,
    login_username: formData.login_username,
    password: formData.password,
    contact_name: formData.contact_name,
    contact_tel: formData.contact_tel,
    mch_short_name: formData.mch_short_name,
    contact_email: formData.contact_email,
    mch_status: formData.mch_status,
    expire_time: formData.expire_time,
    disable_reason: formData.disable_reason,
    type: formData.type,
    remark: formData.remark,
    reset_pass: formData.reset_pass
  })
</script>

<style scoped>
  .reset-pass-row {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .reset-pass-tip {
    font-size: 13px;
    color: var(--el-text-color-secondary);
  }
</style>
