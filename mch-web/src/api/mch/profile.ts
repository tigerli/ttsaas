import request from "@/utils/http";

export interface MchProfile {
  mch_no: string;
  mch_name: string;
  mch_short_name: string;
  type: number;
  contact_name: string | null;
  contact_tel: string | null;
  contact_email: string | null;
  state: number;
  expire_time: string | null;
  disable_reason: string | null;
  remark: string | null;
  create_time: string | null;
  update_time: string | null;
  is_expired: boolean;
  expire_label: string;
}

export interface MchAppAuthStatus {
  value: "normal" | "pending" | "expired" | "disabled" | "app_disabled";
  label: string;
  type: "success" | "warning" | "danger" | "info";
}

export interface MchAppAuth {
  id: number;
  app_code: string;
  app_name: string;
  icon: string | null;
  description: string | null;
  app_status: number;
  auth_status: number;
  start_time: string | null;
  expire_time: string | null;
  expire_label: string;
  remark: string | null;
  create_time: string | null;
  status_info: MchAppAuthStatus;
}

export default {
  profile() {
    return request.get<MchProfile>({
      url: "/mchInfo/profile",
    });
  },
  appAuth() {
    return request.get<MchAppAuth[]>({
      url: "/mchInfo/appAuth",
    });
  },
};
