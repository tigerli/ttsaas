import request from '@/utils/http'

/**
 * 商户登录日志 API
 */
export default {
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/mch/log/getLoginLogPageList',
      params
    })
  },

  delete(params: Record<string, any>) {
    return request.post<any>({
      url: '/mch/log/deleteLoginLog',
      data: params
    })
  }
}
