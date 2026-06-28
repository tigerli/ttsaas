import request from "@/utils/http";

/**
 * 商户角色API
 */
export default {
  /**
   * 获取角色列表
   * @param params 搜索参数
   * @returns 数据列表
   */
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: "/mchRole/index",
      params,
    });
  },

  /**
   * 获取角色详情
   * @param id 角色ID
   * @returns 角色详情
   */
  getDetail(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: "/mchRole/read?id=" + id,
    });
  },

  /**
   * 新增角色
   * @param params 角色数据
   * @returns 执行结果
   */
  add(params: Record<string, any>) {
    return request.post<any>({
      url: "/mchRole/save",
      data: params,
    });
  },

  /**
   * 编辑角色
   * @param params 角色数据
   * @returns 执行结果
   */
  edit(params: Record<string, any>) {
    return request.put<any>({
      url: "/mchRole/update",
      data: params,
    });
  },

  /**
   * 删除角色
   * @param params 包含id的参数
   * @returns 执行结果
   */
  del(params: Record<string, any>) {
    return request.del<any>({
      url: "/mchRole/destroy",
      data: params,
    });
  },

  /**
   * 获取菜单列表（树形）
   * @returns 菜单树
   */
  getMenuTree() {
    return request.get<Api.Common.ApiData[]>({
      url: "/mchRole/menuTree",
    });
  },

  /**
   * 获取角色的菜单权限
   * @param id 角色ID
   * @returns 菜单权限数据
   */
  getMenuByRole(id: number | string) {
    return request.get<Api.Common.ApiData>({
      url: "/mchRole/read?id=" + id,
    });
  },

  /**
   * 保存菜单权限
   * @param params 包含id和menu_ids的参数
   * @returns 执行结果
   */
  saveMenuPermission(params: Record<string, any>) {
    return request.post<any>({
      url: "/mchRole/update",
      data: params,
    });
  },
};
