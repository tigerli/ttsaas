<template>
  <el-dialog
    v-model="visible"
    :title="dialogType === 'add' ? '新增商户用户' : '编辑商户用户'"
    width="700px"
    align-center
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <el-form ref="formRef" :model="formData" :rules="rules" label-width="100px">
      <el-row>
        <el-col :span="12">
          <el-form-item label="商户号" prop="mch_no">
            <el-input
              v-model="formData.mch_no"
              placeholder="请输入商户号"
              :disabled="dialogType === 'edit'"
            />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="用户名" prop="username">
            <el-input
              v-model="formData.username"
              placeholder="请输入用户名"
              :disabled="dialogType === 'edit'"
            />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row>
        <el-col :span="12">
          <el-form-item label="姓名" prop="realname">
            <el-input v-model="formData.realname" placeholder="请输入姓名" />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="手机号" prop="phone">
            <el-input v-model="formData.phone" placeholder="请输入手机号" />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row>
        <el-col :span="24">
          <el-form-item label="邮箱" prop="email">
            <el-input v-model="formData.email" placeholder="请输入邮箱" />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row v-if="dialogType === 'add'">
        <el-col :span="12">
          <el-form-item label="密码" prop="password">
            <el-input
              type="password"
              v-model="formData.password"
              show-password
              placeholder="请输入密码"
            />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="确认密码" prop="password_confirm">
            <el-input
              type="password"
              v-model="formData.password_confirm"
              show-password
              placeholder="请确认密码"
            />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row>
        <el-col :span="12">
          <el-form-item label="状态" prop="status">
            <sa-radio v-model="formData.status" dict="data_status" />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row>
        <el-col :span="24">
          <el-form-item label="备注" prop="remark">
            <el-input
              v-model="formData.remark"
              type="textarea"
              :rows="3"
              placeholder="请输入备注"
            />
          </el-form-item>
        </el-col>
      </el-row>
    </el-form>
    <template #footer>
      <div class="dialog-footer">
        <el-button @click="handleClose">取消</el-button>
        <el-button type="primary" @click="handleSubmit">提交</el-button>
      </div>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
import api from "@/api/user/mch-user";
import { ElMessage } from "element-plus";
import type { FormInstance, FormRules } from "element-plus";

interface Props {
  modelValue: boolean;
  dialogType: string;
  data?: Record<string, any>;
}

interface Emits {
  (e: "update:modelValue", value: boolean): void;
  (e: "success"): void;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: false,
  dialogType: "add",
  data: undefined,
});

const emit = defineEmits<Emits>();

const formRef = ref<FormInstance>();

/**
 * 弹窗显示状态双向绑定
 */
const visible = computed({
  get: () => props.modelValue,
  set: (value) => emit("update:modelValue", value),
});

/**
 * 密码确认验证
 */
const validatePasswordConfirm = (_rule: any, value: any, callback: any) => {
  if (value !== formData.password) {
    callback(new Error("两次输入的密码不一致"));
  } else {
    callback();
  }
};

/**
 * 表单验证规则
 */
const rules = reactive<FormRules>({
  mch_no: [{ required: true, message: "商户号必需填写", trigger: "blur" }],
  username: [
    { required: true, message: "用户名必需填写", trigger: "blur" },
    { min: 2, max: 30, message: "长度在 2 到 30 个字符", trigger: "blur" },
  ],
  password: [
    { required: true, message: "密码必需填写", trigger: "blur" },
    { min: 6, max: 20, message: "长度在 6 到 20 个字符", trigger: "blur" },
  ],
  password_confirm: [
    { required: true, message: "确认密码必需填写", trigger: "blur" },
    { min: 6, max: 20, message: "长度在 6 到 20 个字符", trigger: "blur" },
    { validator: validatePasswordConfirm, trigger: "blur" },
  ],
});

/**
 * 初始数据
 */
const initialFormData = {
  id: null,
  mch_no: "",
  username: "",
  realname: "",
  phone: "",
  email: "",
  password: "",
  password_confirm: "",
  status: 1,
  remark: "",
};

/**
 * 表单数据
 */
const formData = reactive({ ...initialFormData });

/**
 * 监听弹窗打开，初始化表单数据
 */
watch(
  () => props.modelValue,
  (newVal) => {
    if (newVal) {
      initPage();
    }
  },
);

/**
 * 初始化页面数据
 */
const initPage = async () => {
  // 先重置为初始值
  Object.assign(formData, initialFormData);
  // 如果有数据，则填充数据
  if (props.data) {
    await nextTick();
    initForm();
  }
};

/**
 * 初始化表单数据
 */
const initForm = () => {
  if (props.data) {
    for (const key in formData) {
      if (props.data[key] != null && props.data[key] != undefined) {
        (formData as any)[key] = props.data[key];
      }
    }
  }
};

/**
 * 关闭弹窗并重置表单
 */
const handleClose = () => {
  visible.value = false;
  formRef.value?.resetFields();
};

/**
 * 提交表单
 */
const handleSubmit = async () => {
  if (!formRef.value) return;
  try {
    await formRef.value.validate();
    if (props.dialogType === "add") {
      await api.add(formData);
      ElMessage.success("新增成功");
    } else {
      await api.edit(formData);
      ElMessage.success("修改成功");
    }
    emit("success");
    handleClose();
  } catch (error) {
    console.log("表单验证失败:", error);
  }
};
</script>
