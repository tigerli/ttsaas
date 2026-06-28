import request from "@/utils/http";

/**
 * 商户用户API
 */
export default {
  /**
   * 获取商户用户列表
   * @param params 搜索参数
   * @returns 数据列表
   */
  getList(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: "/mchUser/index",
      params,
    });
  },

  /**
   * 获取用户详情
   * @param id 用户ID
   * @returns 用户详情
   */
  getDetail(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: "/mchUser/read?id=" + id,
    });
  },

  /**
   * 新增用户
   * @param params 用户数据
   * @returns 执行结果
   */
  add(params: Record<string, any>) {
    return request.post<any>({
      url: "/mchUser/save",
      data: params,
    });
  },

  /**
   * 编辑用户
   * @param params 用户数据
   * @returns 执行结果
   */
  edit(params: Record<string, any>) {
    return request.put<any>({
      url: "/mchUser/update",
      data: params,
    });
  },

  /**
   * 删除用户
   * @param params 包含id的参数
   * @returns 执行结果
   */
  del(params: Record<string, any>) {
    return request.del<any>({
      url: "/mchUser/destroy",
      data: params,
    });
  },

  /**
   * 重置密码
   * @param params 包含id和password的参数
   * @returns 执行结果
   */
  resetPassword(params: Record<string, any>) {
    return request.post<any>({
      url: "/mchUser/resetPassword",
      data: params,
    });
  },
};
