<template>
  <ElDialog
    v-model="visible"
    title="数据权限"
    width="600px"
    align-center
    class="el-dialog-border"
    @close="handleClose"
  >
    <ElForm :model="form" label-width="100px" class="mt-4">
      <ElFormItem label="角色名称">
        <ElInput v-model="form.name" disabled />
      </ElFormItem>
      <ElFormItem label="角色标识">
        <ElInput v-model="form.code" disabled />
      </ElFormItem>
      <ElFormItem label="数据边界">
        <ElSelect v-model="form.data_scope" class="w-full">
          <ElOption
            v-for="item in scopeList"
            :key="item.value"
            :label="item.label"
            :value="item.value"
          />
        </ElSelect>
      </ElFormItem>
      <ElFormItem label="部门列表" v-show="form.data_scope == 2">
        <div class="w-full">
          <div class="flex gap-4 mb-2">
            <ElCheckbox v-model="isExpandAll" @change="toggleExpandAll">展开/折叠</ElCheckbox>
            <ElCheckbox v-model="isSelectAll" @change="toggleSelectAll">全选/全不选</ElCheckbox>
            <ElCheckbox v-model="checkStrictly" @change="toggleCheckStrictly">父子联动</ElCheckbox>
          </div>
          <div class="border border-gray-200 rounded p-2" style="height: 300px; overflow: auto">
            <ElTree
              ref="treeRef"
              :data="deptList"
              show-checkbox
              node-key="id"
              :default-expand-all="isExpandAll"
              :check-strictly="!checkStrictly"
              :props="{ label: 'label' }"
            />
          </div>
        </div>
      </ElFormItem>
    </ElForm>
    <template #footer>
      <ElButton @click="handleClose">取消</ElButton>
      <ElButton type="primary" @click="savePermission">保存</ElButton>
    </template>
  </ElDialog>
</template>

<script setup lang="ts">
  import { ElMessage } from 'element-plus'
  import roleApi from '@/api/system/role'
  import deptApi from '@/api/system/dept'

  interface Props {
    modelValue: boolean
    data?: Record<string, any>
  }

  interface Emits {
    (e: 'update:modelValue', value: boolean): void
    (e: 'success'): void
  }

  const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    data: () => ({})
  })

  const emit = defineEmits<Emits>()

  const deptList = ref<Api.Common.ApiData[]>([])
  const treeRef = ref()
  const form = ref({
    id: 0,
    name: '',
    code: '',
    data_scope: 1
  })

  const isExpandAll = ref(false)
  const isSelectAll = ref(false)
  const checkStrictly = ref(true)

  const scopeList = [
    { value: 1, label: '全部数据权限' },
    { value: 2, label: '自定义数据权限' },
    { value: 3, label: '本部门数据权限' },
    { value: 4, label: '本部门及以下数据权限' },
    { value: 5, label: '本人数据权限' }
  ]

  /**
   * 弹窗显示状态双向绑定
   */
  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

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
    // 初始化表单
    if (props.data) {
      form.value = {
        id: props.data.id,
        name: props.data.name,
        code: props.data.code,
        data_scope: props.data.data_scope
      }
    }

    // 部门列表
    deptList.value = await deptApi.list({ tree: true })

    // 获取角色已有部门权限
    const res = await roleApi.deptByRole({ id: props.data?.id })
    // 设置选中节点
    if (res && res.depts) {
      const ids = res.depts.map((item: any) => item.id)
      treeRef.value?.setCheckedKeys(ids)
    }
  }

  /**
   * 关闭弹窗
   */
  const handleClose = () => {
    visible.value = false
    // 重置状态
    isExpandAll.value = false
    isSelectAll.value = false
    checkStrictly.value = true
  }

  /**
   * 保存权限配置
   */
  const savePermission = async () => {
    let dept_ids: any[] = []
    if (form.value.data_scope === 2) {
      dept_ids = treeRef.value.getCheckedKeys()
    }

    try {
      await roleApi.dataPermission({
        id: form.value.id,
        data_scope: form.value.data_scope,
        dept_ids
      })
      ElMessage.success('保存成功')
      emit('success')
      handleClose()
    } catch (error) {
      console.error(error)
    }
  }

  /**
   * 切换全部展开/收起状态
   */
  const toggleExpandAll = () => {
    const nodes = treeRef.value?.store.nodesMap
    for (let i in nodes) {
      nodes[i].expanded = isExpandAll.value
    }
  }

  /**
   * 切换全选/全不选状态
   */
  const toggleSelectAll = () => {
    if (isSelectAll.value) {
      treeRef.value?.setCheckedNodes(deptList.value)
    } else {
      treeRef.value?.setCheckedKeys([])
    }
  }

  /**
   * 切换父子联动状态
   * Element UI check-strictly: true (不联动), false (联动)
   * 我们的变量 checkStrictly: true (联动), false (不联动) -> 需要反转
   * 但通常 checkbox 选中表示“开启联动”，所以 checked=true => check-strictly=false
   */
  const toggleCheckStrictly = () => {
    // 实际上 ElTree 的 check-strictly 属性不支持动态修改后立即生效所有逻辑（有时需要重绘），
    // 但 Element Plus 通常支持响应式。
    // 这里我们仅依赖 template 中的 :check-strictly="!checkStrictly"
  }
</script>
