<template>
  <ElDialog
    v-model="visible"
    :title="`${props.data?.app_name || '应用'} - 绑定菜单`"
    width="600px"
    align-center
    class="el-dialog-border"
    :close-on-click-modal="false"
    @close="handleClose"
  >
    <ElScrollbar height="70vh" v-loading="loading">
      <ElTree
        ref="treeRef"
        :data="menuTree"
        node-key="id"
        show-checkbox
        :default-expand-all="false"
        :check-strictly="checkStrictly"
        :props="{ label: 'label', children: 'children' }"
        class="menu-bind-tree"
      >
        <template #default="{ data }">
          <div class="menu-node">
            <span class="menu-node-label">{{ data.label }}</span>
            <span class="menu-node-tags">
              <ElTag v-if="data.is_public === 1" size="small" type="info">公共</ElTag>
              <ElTag v-if="data.type === 3" size="small" type="warning">权限</ElTag>
            </span>
          </div>
        </template>
      </ElTree>
    </ElScrollbar>

    <template #footer>
      <ElButton @click="toggleExpandAll" v-ripple>
        <template #icon>
          <ArtSvgIcon v-if="isExpandAll" icon="ri:collapse-diagonal-line" />
          <ArtSvgIcon v-else icon="ri:expand-diagonal-line" />
        </template>
        {{ isExpandAll ? '收起' : '展开' }}
      </ElButton>
      <ElButton @click="toggleCheck" style="margin-left: 8px">
        {{ checkStrictly ? '非关联选择模式' : '关联选择模式' }}
      </ElButton>
      <ElButton type="primary" :loading="submitting" @click="handleSubmit">保存</ElButton>
    </template>
  </ElDialog>
</template>

<script setup lang="ts">
  import api from '../../api/mch-app'
  import menuApi from '../../api/mch-menu'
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

  const treeRef = ref()
  const loading = ref(false)
  const submitting = ref(false)
  const isExpandAll = ref(true)
  const checkStrictly = ref(true)
  const menuTree = ref<Record<string, any>[]>([])

  const visible = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value)
  })

  watch(
    () => props.modelValue,
    (newVal) => {
      if (newVal) {
        initPage()
      }
    }
  )

  const initPage = async () => {
    if (!props.data?.id) return
    loading.value = true
    try {
      const [menus, checkedIds] = await Promise.all([
        menuApi.list({ tree: true }),
        api.menuIds(props.data.id)
      ])
      menuTree.value = menus || []
      await nextTick()
      isExpandAll.value = true
      treeRef.value?.setCheckedKeys(checkedIds || [])
    } finally {
      loading.value = false
    }
  }

  const handleClose = () => {
    visible.value = false
    menuTree.value = []
    treeRef.value?.setCheckedKeys([])
  }

  const handleSubmit = async () => {
    if (!props.data?.id) return
    submitting.value = true
    try {
      const checked = treeRef.value?.getCheckedKeys(false) || []
      const halfChecked = treeRef.value?.getHalfCheckedKeys?.() || []
      await api.bindMenus({
        id: props.data.id,
        menu_ids: Array.from(new Set([...checked, ...halfChecked]))
      })
      ElMessage.success('保存成功')
      handleClose()
    } finally {
      submitting.value = false
    }
  }

  const toggleExpandAll = () => {
    const tree = treeRef.value
    if (!tree) return

    const nodes = tree.store.nodesMap
    Object.values(nodes).forEach((node: any) => {
      node.expanded = !isExpandAll.value
    })

    isExpandAll.value = !isExpandAll.value
  }

  const toggleCheck = () => {
    checkStrictly.value = !checkStrictly.value
  }
</script>

<style scoped lang="scss">
  .menu-bind-tree {
    padding: 10px 0;
  }

  .menu-node {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    min-width: 0;
  }

  .menu-node-label {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .menu-node-tags {
    display: inline-flex;
    flex: 0 0 auto;
    gap: 6px;
    padding-left: 8px;
  }

  :deep(.el-tree-node__content) {
    padding-right: 8px;
  }
</style>
