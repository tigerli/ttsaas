import request from '@/utils/http'

/**
 * 平台应用 API
 */
export default {
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/mch/app/index',
      params
    })
  },

  read(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: '/mch/app/read?id=' + id
    })
  },

  save(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/app/save',
      data: params
    })
  },

  update(params: Record<string, any>) {
    return request.put<any>({
      url: '/mch/app/update',
      data: params
    })
  },

  delete(params: Record<string, any>) {
    return request.del<any>({
      url: '/mch/app/destroy',
      data: params
    })
  },

  menuIds(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: '/mch/app/menuIds?id=' + id
    })
  },

  bindMenus(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/app/bindMenus',
      data: params
    })
  },

  authList(params: Record<string, any>) {
    return request.get<Api.Common.ApiData>({
      url: '/mch/app/authList',
      params
    })
  },

  saveAuth(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/app/saveAuth',
      data: params
    })
  }
}
