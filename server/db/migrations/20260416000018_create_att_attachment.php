<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * 创建表: att_attachment
 * 附件管理表
 */
final class CreateAttAttachment extends AbstractMigration
{
    public function up(): void
    {
        if ($this->hasTable('att_attachment')) {
            return;
        }

        $table = $this->table('att_attachment', [
            'id' => false,
            'primary_key' => ['id'],
            'engine' => 'InnoDB',
            'encoding' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'comment' => '附件管理表',
        ]);

        $table->addColumn('id', 'biginteger', ['identity' => true, 'signed' => false, 'comment' => '主键ID'])
            ->addColumn('category_id', 'integer', ['default' => 1, 'comment' => '附件分类ID'])
            ->addColumn('storage_mode', 'integer', ['limit' => 4, 'default' => 1, 'comment' => '存储模式'])
            ->addColumn('origin_name', 'string', ['limit' => 255, 'comment' => '原文件名'])
            ->addColumn('object_name', 'string', ['limit' => 255, 'comment' => '新文件名'])
            ->addColumn('mime_type', 'string', ['limit' => 128, 'null' => true, 'comment' => 'Mime类型'])
            ->addColumn('storage_path', 'string', ['limit' => 255, 'comment' => '存储位置'])
            ->addColumn('hash', 'string', ['limit' => 64, 'comment' => '文件hash'])
            ->addColumn('suffix', 'string', ['limit' => 32, 'comment' => '文件后缀'])
            ->addColumn('size_byte', 'biginteger', ['default' => 0, 'comment' => '文件大小(字节)'])
            ->addColumn('size_info', 'string', ['limit' => 64, 'default' => '', 'comment' => '文件大小'])
            ->addColumn('url', 'string', ['limit' => 500, 'comment' => 'URL地址'])
            ->addColumn('remark', 'string', ['limit' => 255, 'null' => true, 'comment' => '备注'])
            ->addColumn('created_by', 'integer', ['null' => true, 'comment' => '创建者'])
            ->addColumn('updated_by', 'integer', ['null' => true, 'comment' => '更新者'])
            ->addColumn('create_time', 'datetime', ['null' => true, 'comment' => '创建时间'])
            ->addColumn('update_time', 'datetime', ['null' => true, 'comment' => '修改时间'])
            ->addColumn('delete_time', 'datetime', ['null' => true, 'comment' => '删除时间'])
            ->addIndex(['category_id'], ['name' => 'idx_category_id'])
            ->addIndex(['hash'], ['name' => 'idx_hash'])
            ->addIndex(['mime_type'], ['name' => 'idx_mime_type'])
            ->create();
    }

    public function down(): void
    {
        $this->table('att_attachment')->drop()->save();
    }
}
