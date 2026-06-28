<template>
  <el-drawer v-model="visible" size="70%" title="查看详情" :footer="false">
    <!-- 详情 start -->
    <div>
      <el-descriptions :column="1" label-width="100px" border>
        <el-descriptions-item label="商户名称">
          <div v-text="formData?.mch_name"></div>
        </el-descriptions-item>
        <el-descriptions-item label="登录名">
          <div v-text="formData?.login_username || '-'"></div>
        </el-descriptions-item>
        <el-descriptions-item label="联系人姓名">
          <div v-text="formData?.contact_name"></div>
        </el-descriptions-item>
        <el-descriptions-item label="商户简称">
          <div v-text="formData?.mch_short_name"></div>
        </el-descriptions-item>
        <el-descriptions-item label="联系人手机号">
          <div v-text="formData?.contact_tel"></div>
        </el-descriptions-item>
        <el-descriptions-item label="联系人邮箱">
          <div v-text="formData?.contact_email"></div>
        </el-descriptions-item>
        <el-descriptions-item label="商户状态">
          <sa-dict :value="formData?.mch_status" dict="mch_status" render="span" />
        </el-descriptions-item>
        <el-descriptions-item label="到期时间">
          <div v-text="formData?.expire_time || '长期有效'"></div>
        </el-descriptions-item>
        <el-descriptions-item label="禁用原因">
          <div v-text="formData?.disable_reason || '-'"></div>
        </el-descriptions-item>
        <el-descriptions-item label="商户类型">
          <sa-dict :value="formData?.type" dict="mch_type" render="span" />
        </el-descriptions-item>
        <el-descriptions-item label="初始用户ID（创建商户时，允许商户登录的用户）">
          <div v-text="formData?.init_user_id"></div>
        </el-descriptions-item>
        <el-descriptions-item label="创建者用户ID">
          <div v-text="formData?.created_uid"></div>
        </el-descriptions-item>
      </el-descriptions>
    </div>
    <!-- 详情 end -->
  </el-drawer>
</template>

<script setup lang="ts">
   import api from '../../api/mch-info'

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
    dialogType: 'view',
    data: undefined
  })

  const emit = defineEmits<Emits>()

  /**
   * 弹窗显示状态双向绑定
   */
  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  /**
   * 初始数据
   */
  const initialFormData = {
    mch_name: '',
    login_username: '',
    contact_name: '',
    mch_short_name: '',
    contact_tel: '',
    contact_email: '',
    state: 1,
    mch_status: 'normal',
    disable_type: '',
    expire_time: '',
    disable_reason: '',
    type: 1,
    id: null,
    remark: '',
    init_user_id: '',
    created_uid: '',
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
    if (props.data) {
      await nextTick()
      initForm()
    }
  }

  /**
   * 初始化表单数据
   */
  const initForm = async () => {
    if (props.data && props.data.id) {
      const data = await api.read(props.data.id)
      for (const key in formData) {
        if (data[key] != null && data[key] != undefined) {
          ;(formData as any)[key] = data[key]
        }
      }
    }
  }
</script>
