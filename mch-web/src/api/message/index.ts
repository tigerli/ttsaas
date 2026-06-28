import request from "@/utils/http";

/**
 * 消息中心 API接口
 */
export default {
  /**
   * 获取数据列表
   * @param params 搜索参数
   * @returns 数据列表
   */
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: "/mchMessage/index",
      params,
    });
  },

  /**
   * 读取数据
   * @param id 数据ID
   * @returns 数据详情
   */
  read(id: number | string) {
    return request.get<Record<string, any>>({
      url: "/mchMessage/read?id=" + id,
    });
  },

  /**
   * 获取进入系统时展示的未读消息
   * @param limit 展示条数
   * @returns 未读消息列表
   */
  unreadPopup(limit = 5) {
    return request.get<Record<string, any>[]>({
      url: "/mchMessage/unreadPopup",
      params: { limit },
      showErrorMessage: false,
    });
  },

  /**
   * 标记已读
   * @param id 消息ID
   * @returns 执行结果
   */
  markRead(id: number | string) {
    return request.post<any>({
      url: "/mchMessage/markRead",
      data: { id },
    });
  },
};
