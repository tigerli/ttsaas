import request from '@/utils/http'

/**
 * 首页统计 API
 */
export default {
  /**
   * 统计数字面板
   * @returns 统计数据
   */
  numCount() {
    return request.get<Api.Common.ApiData>({
      url: '/mch/chart/numCount'
    })
  }
}
