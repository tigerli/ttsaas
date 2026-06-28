<template>
  <ElDialog
    v-model="visible"
    title="菜单权限"
    width="600px"
    align-center
    class="el-dialog-border"
    @close="handleClose"
  >
    <ElScrollbar height="70vh">
      <ElTree
        ref="treeRef"
        :data="menuList"
        show-checkbox
        node-key="id"
        :default-expand-all="false"
        :check-strictly="checkStrictly"
      >
        <template #default="{ data }">
          <div class="flex-c gap-2">
            <span>{{ data.name }}</span>
            <ElTag :type="getMenuTypeTag(data)" size="small">{{
              getMenuTypeText(data)
            }}</ElTag>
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
        {{ isExpandAll ? "收起" : "展开" }}
      </ElButton>
      <ElButton @click="toggleCheck" style="margin-left: 8px">{{
        checkStrictly ? "非关联选择模式" : "关联选择模式"
      }}</ElButton>
      <ElButton type="primary" @click="savePermission">保存</ElButton>
    </template>
  </ElDialog>
</template>

<script setup lang="ts">
import api from "@/api/role/mch-role";
import { ElMessage } from "element-plus";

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

const menuList = ref<Api.Common.ApiData[]>([]);
const treeRef = ref();

const isExpandAll = ref(true);
const checkStrictly = ref(true);

/**
 * 弹窗显示状态双向绑定
 */
const visible = computed({
  get: () => props.modelValue,
  set: (value) => emit("update:modelValue", value),
});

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
  // 菜单列表
  try {
    const menuData = await api.getMenuTree();
    menuList.value = menuData || [];
  } catch (error) {
    console.error("获取菜单列表失败:", error);
    menuList.value = [];
  }

  // 获取角色已有权限
  if (props.data?.id) {
    try {
      const roleMenuData = await api.getMenuByRole(props.data.id);
      // 后端返回的是列表数据，提取menu_ids
      const menuIds = roleMenuData?.menu_ids || [];
      await nextTick();
      treeRef.value?.setCheckedKeys(menuIds);
    } catch (error) {
      console.error("获取角色菜单权限失败:", error);
    }
  }
};

/**
 * 获取菜单类型标签颜色
 * @param row 菜单行数据
 * @returns 标签颜色类型
 */
const getMenuTypeTag = (
  row: any,
): "primary" | "success" | "warning" | "info" | "danger" => {
  if (row.type == 1) return "info";
  if (row.type == 2) return "primary";
  if (row.type == 3) return "danger";
  return "info";
};

/**
 * 获取菜单类型文本
 * @param row 菜单行数据
 * @returns 菜单类型文本
 */
const getMenuTypeText = (row: any): string => {
  if (row.type == 1) return "目录";
  if (row.type == 2) return "菜单";
  if (row.type == 3) return "按钮";
  return "未知";
};

/**
 * 关闭弹窗并清空选中状态
 */
const handleClose = () => {
  visible.value = false;
  treeRef.value?.setCheckedKeys([]);
};

/**
 * 保存权限配置
 */
const savePermission = async () => {
  const checkedKeys = treeRef.value?.getCheckedKeys() || [];
  try {
    await api.saveMenuPermission({
      id: props.data?.id,
      menu_ids: checkedKeys,
    });
    ElMessage.success("保存成功");
    emit("success");
    handleClose();
  } catch (error) {
    console.error("保存权限失败:", error);
  }
};

/**
 * 切换全部展开/收起状态
 */
const toggleExpandAll = () => {
  const tree = treeRef.value;
  if (!tree) return;

  const nodes = tree.store.nodesMap;
  Object.values(nodes).forEach((node: any) => {
    node.expanded = !isExpandAll.value;
  });

  isExpandAll.value = !isExpandAll.value;
};

/**
 * 切换关联选择/非关联选择状态
 */
const toggleCheck = () => {
  const tree = treeRef.value;
  if (!tree) return;

  checkStrictly.value = !checkStrictly.value;
};
</script>
