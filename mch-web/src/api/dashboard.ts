import request from "@/utils/http";

/**
 * 商户首页统计API
 */
export default {
  /**
   * 数据统计
   */
  index(params?: Record<string, any>) {
    return request.get<Api.Common.ApiData>({
      url: "/mainChart/index",
      params,
    });
  },

  /**
   * 数量统计
   */
  numCount() {
    return request.get<Api.Common.ApiData>({
      url: "/mainChart/numCount",
    });
  },

};

/**
 * 基础数据统计（运营平台）
 * @returns 响应
 */
export function fetchStatistics() {
  return request.get<any>({
    url: "/mainChart/numCount",
  });
}

/**
 * 登录统计图表数据
 * @returns 响应
 */
export function fetchLoginChart() {
  return request.get<any>({
    url: "/mainChart/index",
  });
}

/**
 * 登录统计图表数据
 * @returns 响应
 */
export function fetchLoginBarChart() {
  return request.get<any>({
    url: "/mainChart/index",
  });
}
