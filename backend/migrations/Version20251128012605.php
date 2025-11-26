<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250101 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create upload_sessions and stored_files tables';
    }

    public function up(Schema $schema): void
    {
        // Upload Sessions
        $table = $schema->createTable('upload_session');
        $table->addColumn('id', 'string', ['length' => 36]);
        $table->addColumn('original_filename', 'string', ['length' => 255]);
        $table->addColumn('size_bytes', 'integer');
        $table->addColumn('mime_type', 'string', ['length' => 128]);
        $table->addColumn('status', 'string', ['length' => 32]);
        $table->addColumn('chunk_size_bytes', 'integer');
        $table->addColumn('total_chunks', 'integer');
        $table->addColumn('created_at', 'datetime_immutable');
        $table->addColumn('completed_at', 'datetime_immutable', ['notnull' => false]);
        $table->addColumn('stored_path', 'string', ['length' => 255, 'notnull' => false]);
        $table->addColumn('md5_checksum', 'string', ['length' => 64, 'notnull' => false]);
        $table->setPrimaryKey(['id']);

        // Stored Files
        $s = $schema->createTable('stored_files');
        $s->addColumn('id', 'integer', ['autoincrement' => true]);
        $s->addColumn('checksum', 'string', ['length' => 64]);
        $s->addColumn('path', 'string', ['length' => 255]);
        $s->addColumn('original_filename', 'string', ['length' => 255]);
        $s->addColumn('mime_type', 'string', ['length' => 128]);
        $s->addColumn('size_bytes', 'integer');
        $s->addColumn('created_at', 'datetime_immutable');
        $s->addColumn('last_accessed_at', 'datetime_immutable');
        $s->setPrimaryKey(['id']);
        $s->addUniqueIndex(['checksum'], 'uniq_checksum');
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('upload_session');
        $schema->dropTable('stored_files');
    }
}
