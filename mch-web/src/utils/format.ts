/**
 * 金额格式化工具
 * 用于将分转换为元，并格式化显示
 */

/**
 * 将金额从分转换为元
 * @param amount 金额（分）
 * @returns 金额（元），保留两位小数
 */
export const formatAmount = (
  amount: number | string | null | undefined,
): string => {
  if (amount === null || amount === undefined) {
    return "0.00";
  }

  const num = typeof amount === "string" ? parseInt(amount, 10) : amount;

  if (isNaN(num)) {
    return "0.00";
  }

  return (num / 100).toFixed(2);
};

/**
 * 将金额从分转换为元，并添加货币符号
 * @param amount 金额（分）
 * @param symbol 货币符号，默认为 ¥
 * @returns 格式化后的金额字符串，如 ¥10.00
 */
export const formatCurrency = (
  amount: number | string | null | undefined,
  symbol: string = "¥",
): string => {
  return symbol + formatAmount(amount);
};

/**
 * 将金额从分转换为元（不补零）
 * @param amount 金额（分）
 * @returns 金额（元），根据需要显示小数
 */
export const formatAmountRaw = (
  amount: number | string | null | undefined,
): string => {
  if (amount === null || amount === undefined) {
    return "0";
  }

  const num = typeof amount === "string" ? parseInt(amount, 10) : amount;

  if (isNaN(num)) {
    return "0";
  }

  const result = num / 100;
  return result.toString();
};

/**
 * 将元转换为分
 * @param amount 金额（元）
 * @returns 金额（分），整数
 */
export const yuanToCent = (amount: number | string): number => {
  const num = typeof amount === "string" ? parseFloat(amount) : amount;

  if (isNaN(num)) {
    return 0;
  }

  return Math.round(num * 100);
};
