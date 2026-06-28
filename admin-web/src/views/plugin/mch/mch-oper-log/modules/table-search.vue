<template>
  <sa-search-bar
    ref="searchBarRef"
    v-model="formData"
    label-width="90px"
    :showExpand="true"
    @reset="handleReset"
    @search="handleSearch"
    @expand="handleExpand"
  >
    <el-col v-bind="setSpan(6)">
      <el-form-item label="商户号" prop="mch_no">
        <el-input v-model="formData.mch_no" placeholder="请输入商户号" clearable />
      </el-form-item>
    </el-col>
    <el-col v-bind="setSpan(6)">
      <el-form-item label="操作用户" prop="username">
        <el-input v-model="formData.username" placeholder="请输入操作用户" clearable />
      </el-form-item>
    </el-col>
    <el-col v-bind="setSpan(6)">
      <el-form-item label="业务名称" prop="service_name">
        <el-input v-model="formData.service_name" placeholder="请输入业务名称" clearable />
      </el-form-item>
    </el-col>
    <el-col v-bind="setSpan(6)" v-show="isExpanded">
      <el-form-item label="操作路由" prop="router">
        <el-input v-model="formData.router" placeholder="请输入操作路由" clearable />
      </el-form-item>
    </el-col>
    <el-col v-bind="setSpan(6)" v-show="isExpanded">
      <el-form-item label="操作IP" prop="ip">
        <el-input v-model="formData.ip" placeholder="请输入操作IP" clearable />
      </el-form-item>
    </el-col>
    <el-col v-bind="setSpan(12)" v-show="isExpanded">
      <el-form-item label="操作时间" prop="create_time">
        <el-date-picker
          v-model="formData.create_time"
          type="datetimerange"
          range-separator="至"
          start-placeholder="开始时间"
          end-placeholder="结束时间"
          value-format="YYYY-MM-DD HH:mm:ss"
          clearable
        />
      </el-form-item>
    </el-col>
  </sa-search-bar>
</template>

<script setup lang="ts">
  interface Props {
    modelValue: Record<string, any>
  }
  interface Emits {
    (e: 'update:modelValue', value: Record<string, any>): void
    (e: 'search', params: Record<string, any>): void
    (e: 'reset'): void
  }

  const props = defineProps<Props>()
  const emit = defineEmits<Emits>()
  const isExpanded = ref(false)
  const searchBarRef = ref()
  const formData = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val)
  })

  function handleReset() {
    searchBarRef.value?.ref.resetFields()
    emit('reset')
  }

  function handleSearch() {
    emit('search', formData.value)
  }

  function handleExpand(expanded: boolean) {
    isExpanded.value = expanded
  }

  const setSpan = (span: number) => ({
    span,
    xs: 24,
    sm: span >= 12 ? span : 12,
    md: span >= 8 ? span : 8,
    lg: span,
    xl: span
  })
</script>
