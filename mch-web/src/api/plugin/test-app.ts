import request from "@/utils/http";

export interface TestAppSummaryItem {
  label: string;
  value: number;
  unit: string;
}

export interface TestAppRecord {
  id: number;
  name: string;
  status: string;
  create_time: string;
}

export interface TestAppOverview {
  mch_no: string;
  summary: TestAppSummaryItem[];
  records: TestAppRecord[];
}

export default {
  overview() {
    return request.get<TestAppOverview>({
      url: "/testApp/overview",
    });
  },
};
