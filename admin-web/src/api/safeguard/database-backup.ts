import request from '@/utils/http'

/**
 * 数据库备份API
 */
export default {
  list(params: Record<string, any>) {
    return request.get<Api.Common.ApiPage>({
      url: '/sys/database/backupList',
      params
    })
  },

  tables() {
    return request.get<any[]>({
      url: '/sys/database/backupTables'
    })
  },

  parts(params: Record<string, any>) {
    return request.get<any[]>({
      url: '/sys/database/backupParts',
      params
    })
  },

  create(params: Record<string, any>) {
    return request.post<any>({
      url: '/sys/database/backupCreate',
      data: params
    })
  },

  restore(params: Record<string, any>) {
    return request.post<any>({
      url: '/sys/database/backupRestore',
      data: params
    })
  },

  delete(params: Record<string, any>) {
    return request.post<any>({
      url: '/sys/database/backupDelete',
      data: params
    })
  },

  download(params: Record<string, any>) {
    return request.get<Blob>({
      url: '/sys/database/backupDownload',
      params,
      responseType: 'blob'
    })
  }
}
