import request from '@/utils/http'

/**
 * 商户信息表 API接口
 */
export default {
  /**
   * 获取数据列表
   * @param params 搜索参数
   * @returns 数据列表
   */
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/mch/info/index',
      params
    })
  },

  /**
   * 读取数据
   * @param id 数据ID
   * @returns 数据详情
   */
  read(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: '/mch/info/read?id=' + id
    })
  },

  /**
   * 获取商户管理员列表
   * @param id 商户ID
   * @returns 管理员列表
   */
  adminUsers(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/mch/info/adminUsers',
      params
    })
  },

  /**
   * 获取商户应用授权
   */
  appAuthList(params: Record<string, any>) {
    return request.get<Api.Common.ApiData>({
      url: '/mch/app/authList',
      params
    })
  },

  /**
   * 保存商户应用授权
   */
  saveAppAuth(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/app/saveAuth',
      data: params
    })
  },

  /**
   * 创建数据
   * @param params 数据参数
   * @returns 执行结果
   */
  save(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/info/save',
      data: params
    })
  },

  /**
   * 更新数据
   * @param params 数据参数
   * @returns 执行结果
   */
  update(params: Record<string, any>) {
    return request.put<any>({
      url: '/mch/info/update',
      data: params
    })
  },

  /**
   * 删除数据
   * @param id 数据ID
   * @returns 执行结果
   */
  delete(params: Record<string, any>) {
    return request.del<any>({
      url: '/mch/info/destroy',
      data: params
    })
  }
}
