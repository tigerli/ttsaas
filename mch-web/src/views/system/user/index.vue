<template>
  <div class="art-full-height">
    <!-- 搜索面板 -->
    <TableSearch
      v-model="searchForm"
      @search="handleSearch"
      @reset="resetSearchParams"
    />

    <ElCard class="art-table-card" shadow="never">
      <!-- 表格头部 -->
      <ArtTableHeader
        v-model:columns="columnChecks"
        :loading="loading"
        @refresh="refreshData"
      >
        <template #left>
          <ElSpace wrap>
            <ElButton v-permission="'mch:MchUser:save'" @click="showDialog('add')" v-ripple>
              <template #icon>
                <ArtSvgIcon icon="ri:add-fill" />
              </template>
              新增
            </ElButton>
            <ElButton
              v-permission="'mch:MchUser:destroy'"
              :disabled="selectedRows.length === 0"
              @click="deleteSelectedRows(api.del, refreshData)"
              v-ripple
            >
              <template #icon>
                <ArtSvgIcon icon="ri:delete-bin-5-line" />
              </template>
              删除
            </ElButton>
          </ElSpace>
        </template>
      </ArtTableHeader>

      <!-- 表格 -->
      <ArtTable
        ref="tableRef"
        rowKey="id"
        :loading="loading"
        :data="data"
        :columns="columns"
        :pagination="pagination"
        @sort-change="handleSortChange"
        @selection-change="handleSelectionChange"
        @pagination:size-change="handleSizeChange"
        @pagination:current-change="handleCurrentChange"
      >
        <!-- 操作列 -->
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton
              v-permission="'mch:MchUser:update'"
              type="secondary"
              @click="showDialog('edit', row)"
            />
            <SaButton
              v-if="row.is_admin != 1"
              v-permission="'mch:MchUser:destroy'"
              type="error"
              @click="deleteRow(row, api.del, refreshData)"
            />
            <ElDropdown v-if="checkAuth('mch:MchUser:password')">
              <ArtIconButton
                icon="ri:more-2-fill"
                class="!size-8 bg-g-200 dark:bg-g-300/45 text-sm"
              />
              <template #dropdown>
                <ElDropdownMenu>
                  <ElDropdownItem @click="handleResetPassword(row)">
                    <div class="flex-c gap-2">
                      <ArtSvgIcon icon="ri:lock-password-line" />
                      <span>重置密码</span>
                    </div>
                  </ElDropdownItem>
                </ElDropdownMenu>
              </template>
            </ElDropdown>
          </div>
        </template>
      </ArtTable>
    </ElCard>

    <!-- 编辑弹窗 -->
    <EditDialog
      v-model="dialogVisible"
      :dialog-type="dialogType"
      :data="dialogData"
      @success="refreshData"
    />
  </div>
</template>

<script setup lang="ts">
import { useTable } from "@/hooks/core/useTable";
import { useSaiAdmin } from "@/composables/useSaiAdmin";
import { ElMessageBox, ElMessage } from "element-plus";
import api from "@/api/user/mch-user";
import TableSearch from "./modules/table-search.vue";
import EditDialog from "./modules/edit-dialog.vue";
import { checkAuth } from "@/utils/tool";

// 搜索表单
const searchForm = reactive({
  mch_no: undefined as string | undefined,
  keyword: undefined as string | undefined,
  status: "" as string | number | undefined,
});

// 搜索处理
const handleSearch = (params: Record<string, any>) => {
  Object.assign(searchParams, params);
  getData();
};

// 表格配置
const {
  columns,
  columnChecks,
  data,
  loading,
  getData,
  searchParams,
  pagination,
  resetSearchParams,
  handleSortChange,
  handleSizeChange,
  handleCurrentChange,
  refreshData,
} = useTable({
  core: {
    apiFn: api.getList,
    columnsFactory: () => [
      { type: "selection" },
      { type: "index", width: 60, label: "序号" },
      { prop: "mch_no", label: "商户号", minWidth: 150 },
      {
        prop: "avatar",
        label: "用户",
        minWidth: 200,
        saiType: "imageAndText",
        saiFirst: "username",
        saiSecond: "email",
      },
      { prop: "realname", label: "姓名", minWidth: 120 },
      { prop: "phone", label: "手机号", width: 130 },
      {
        prop: "status",
        label: "状态",
        width: 80,
        saiType: "dict",
        saiDict: "data_status",
      },
      { prop: "create_time", label: "创建时间", width: 170 },
      {
        prop: "operation",
        label: "操作",
        width: 140,
        fixed: "right",
        useSlot: true,
      },
    ],
  },
});

// 编辑配置
const {
  dialogType,
  dialogVisible,
  dialogData,
  showDialog,
  deleteRow,
  deleteSelectedRows,
  handleSelectionChange,
  selectedRows,
} = useSaiAdmin();

/**
 * 重置密码
 * @param row 用户数据
 */
const handleResetPassword = (row: any) => {
  ElMessageBox.prompt("请输入新密码（默认: 123456）", "重置密码", {
    confirmButtonText: "确定",
    cancelButtonText: "取消",
    inputPattern: /^.{6,16}$/,
    inputErrorMessage: "密码长度在6到16之间",
    inputValue: "123456",
    type: "warning",
  }).then(({ value }) => {
    api.resetPassword({ id: row.id, password: value }).then(() => {
      ElMessage.success("密码重置成功");
    });
  });
};
</script>
