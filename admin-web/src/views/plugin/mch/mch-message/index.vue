<template>
  <div class="art-full-height">
    <ElCard class="art-table-card" shadow="never">
      <ElForm :model="searchForm" inline class="mb-4">
        <ElFormItem label="接收商户">
          <ElSelect
            v-model="searchForm.mch_no"
            placeholder="全部接收对象"
            clearable
            filterable
            style="width: 220px"
          >
            <ElOption
              v-for="item in merchantOptions"
              :key="item.mch_no"
              :label="item.label"
              :value="item.mch_no"
            />
          </ElSelect>
        </ElFormItem>
        <ElFormItem label="消息标题">
          <ElInput v-model="searchForm.title" placeholder="请输入" clearable style="width: 220px" />
        </ElFormItem>
        <ElFormItem label="消息类型">
          <ElSelect v-model="searchForm.type" placeholder="请选择" clearable style="width: 140px">
            <ElOption label="系统通知" :value="1" />
            <ElOption label="业务消息" :value="2" />
          </ElSelect>
        </ElFormItem>
        <ElFormItem>
          <ElButton type="primary" @click="handleSearch">
            <template #icon>
              <ArtSvgIcon icon="ri:search-line" />
            </template>
            搜索
          </ElButton>
          <ElButton @click="handleReset">
            <template #icon>
              <ArtSvgIcon icon="ri:refresh-line" />
            </template>
            重置
          </ElButton>
        </ElFormItem>
      </ElForm>

      <ArtTableHeader v-model:columns="columnChecks" :loading="loading" @refresh="refreshData">
        <template #left>
          <ElSpace wrap>
            <ElButton @click="showDialog('add')" v-ripple>
              <template #icon>
                <ArtSvgIcon icon="ri:add-fill" />
              </template>
              发布消息
            </ElButton>
            <ElButton
              :disabled="selectedRows.length === 0"
              @click="deleteSelectedRows(api.delete, refreshData)"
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
        <template #target="{ row }">
          {{ row.target_name || row.mch_no || '全体商户' }}
        </template>
        <template #operation="{ row }">
          <div class="flex gap-2">
            <SaButton type="secondary" @click="showDialog('edit', row)" />
            <SaButton type="error" @click="deleteRow(row, api.delete, refreshData)" />
          </div>
        </template>
      </ArtTable>
    </ElCard>

    <ElDialog
      v-model="dialogVisible"
      :title="dialogType === 'add' ? '发布商户消息' : '编辑商户消息'"
      width="720px"
      :close-on-click-modal="false"
      @close="handleClose"
    >
      <ElForm ref="formRef" :model="formData" :rules="rules" label-width="100px">
        <ElFormItem label="发布范围" prop="target_scope">
          <ElRadioGroup v-model="formData.target_scope">
            <ElRadio value="all">全体商户</ElRadio>
            <ElRadio value="merchant">指定商户</ElRadio>
          </ElRadioGroup>
        </ElFormItem>
        <ElFormItem v-if="formData.target_scope === 'merchant'" label="接收商户" prop="mch_no">
          <ElSelect
            v-model="formData.mch_no"
            placeholder="请选择接收商户"
            clearable
            filterable
            class="w-full"
          >
            <ElOption
              v-for="item in merchantOptions"
              :key="item.mch_no"
              :label="item.label"
              :value="item.mch_no"
            />
          </ElSelect>
        </ElFormItem>
        <ElFormItem label="消息标题" prop="title">
          <ElInput v-model="formData.title" placeholder="请输入消息标题" />
        </ElFormItem>
        <ElFormItem label="消息类型" prop="type">
          <ElRadioGroup v-model="formData.type">
            <ElRadio :value="1">系统通知</ElRadio>
            <ElRadio :value="2">业务消息</ElRadio>
          </ElRadioGroup>
        </ElFormItem>
        <ElFormItem label="消息级别" prop="level">
          <ElRadioGroup v-model="formData.level">
            <ElRadio :value="1">普通</ElRadio>
            <ElRadio :value="2">重要</ElRadio>
          </ElRadioGroup>
        </ElFormItem>
        <ElFormItem label="过期时间" prop="expire_time">
          <ElDatePicker
            v-model="formData.expire_time"
            type="datetime"
            value-format="YYYY-MM-DD HH:mm:ss"
            placeholder="留空表示长期有效"
            clearable
          />
        </ElFormItem>
        <ElFormItem label="状态" prop="status">
          <ElRadioGroup v-model="formData.status">
            <ElRadio :value="1">启用</ElRadio>
            <ElRadio :value="0">停用</ElRadio>
          </ElRadioGroup>
        </ElFormItem>
        <ElFormItem label="消息内容" prop="content">
          <ElInput v-model="formData.content" type="textarea" :rows="6" placeholder="请输入消息内容" />
        </ElFormItem>
      </ElForm>

      <template #footer>
        <ElButton @click="handleClose">取消</ElButton>
        <ElButton type="primary" @click="handleSubmit">提交</ElButton>
      </template>
    </ElDialog>
  </div>
</template>

<script setup lang="ts">
  import { useTable } from '@/hooks/core/useTable'
  import { useSaiAdmin } from '@/composables/useSaiAdmin'
  import api from '../api/mch-message'
  import mchInfoApi from '../api/mch-info'
  import { ElMessage } from 'element-plus'
  import type { FormInstance, FormRules } from 'element-plus'

  interface MerchantOption {
    mch_no: string
    label: string
  }

  const searchForm = ref({
    mch_no: undefined,
    title: undefined,
    type: undefined
  })

  const merchantOptions = ref<MerchantOption[]>([])

  const normalizeRows = (res: any): any[] => {
    if (Array.isArray(res)) return res
    if (Array.isArray(res?.data)) return res.data
    if (Array.isArray(res?.list)) return res.list
    if (Array.isArray(res?.records)) return res.records
    return []
  }

  const loadMerchantOptions = async () => {
    const res = await mchInfoApi.list({ platType: 'all', orderField: 'id', orderType: 'desc' })
    merchantOptions.value = normalizeRows(res)
      .filter((item) => item.mch_no)
      .map((item) => ({
        mch_no: item.mch_no,
        label: item.mch_short_name || item.mch_name || item.mch_no
      }))
  }

  const handleSearch = () => {
    Object.assign(searchParams, searchForm.value)
    getData()
  }

  const handleReset = () => {
    searchForm.value = {
      mch_no: undefined,
      title: undefined,
      type: undefined
    }
    resetSearchParams()
  }

  const formatType = (type: number) => (type === 2 ? '业务消息' : '系统通知')
  const formatLevel = (level: number) => (level === 2 ? '重要' : '普通')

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
    refreshData
  } = useTable({
    core: {
      apiFn: api.list,
      columnsFactory: () => [
        { type: 'selection' },
        { prop: 'title', label: '消息标题', minWidth: 220 },
        { prop: 'target', label: '接收对象', width: 180, useSlot: true },
        { prop: 'type', label: '消息类型', width: 110, formatter: (row: any) => formatType(row.type) },
        { prop: 'level', label: '级别', width: 90, formatter: (row: any) => formatLevel(row.level) },
        { prop: 'status', label: '状态', saiType: 'dict', saiDict: 'data_status', width: 90 },
        { prop: 'publish_time', label: '发布时间', width: 180 },
        { prop: 'operation', label: '操作', width: 130, fixed: 'right', useSlot: true }
      ]
    }
  })

  const {
    dialogType,
    dialogVisible,
    dialogData,
    showDialog,
    deleteRow,
    deleteSelectedRows,
    handleSelectionChange,
    selectedRows
  } = useSaiAdmin()

  const formRef = ref<FormInstance>()
  const rules = reactive<FormRules>({
    title: [{ required: true, message: '消息标题必须填写', trigger: 'blur' }],
    content: [{ required: true, message: '消息内容必须填写', trigger: 'blur' }],
    type: [{ required: true, message: '消息类型必须选择', trigger: 'change' }]
  })

  const initialFormData = {
    id: null,
    target_scope: 'all',
    mch_no: '',
    title: '',
    content: '',
    type: 1,
    level: 1,
    expire_time: '',
    status: 1
  }
  const formData = reactive({ ...initialFormData })

  watch(dialogVisible, (visible) => {
    if (!visible) return
    loadMerchantOptions()
    Object.assign(formData, initialFormData)
    if (dialogData.value) {
      Object.assign(formData, dialogData.value)
      formData.target_scope = formData.mch_no ? 'merchant' : 'all'
    }
  })

  watch(
    () => formData.target_scope,
    (value) => {
      if (value === 'all') {
        formData.mch_no = ''
      }
    }
  )

  const handleClose = () => {
    dialogVisible.value = false
    formRef.value?.resetFields()
  }

  const handleSubmit = async () => {
    if (!formRef.value) return
    await formRef.value.validate()
    if (formData.target_scope === 'merchant' && !formData.mch_no) {
      ElMessage.warning('请选择接收商户')
      return
    }
    if (formData.target_scope === 'all') {
      formData.mch_no = ''
    }
    if (dialogType.value === 'add') {
      await api.save(formData)
      ElMessage.success('发布成功')
    } else {
      await api.update(formData)
      ElMessage.success('修改成功')
    }
    refreshData()
    handleClose()
  }

  onMounted(() => {
    loadMerchantOptions()
  })
</script>
