import request from "@/utils/http";

/**
 * 登录日志数据API
 */
export default {
  /**
   * 数据列表
   * @param params 搜索参数
   * @returns 数据列表
   */
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: "/system/getLoginLogList",
      params,
    });
  },
};
