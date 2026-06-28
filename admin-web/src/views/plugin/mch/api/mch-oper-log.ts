import request from '@/utils/http'

/**
 * 商户操作日志 API
 */
export default {
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/mch/log/getOperLogPageList',
      params
    })
  },

  delete(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/log/deleteOperLog',
      data: params
    })
  }
}
