-- Remove individually identifying legacy traffic records and IP-keyed likes.
DROP TABLE IF EXISTS visitors;

CREATE TABLE visitors (
    visit_date DATE NOT NULL,
    page_visited VARCHAR(191) NOT NULL,
    page_views BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (visit_date, page_visited)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DELETE FROM post_likes;

ALTER TABLE post_likes
    DROP INDEX unique_post_like,
    DROP COLUMN visitor_ip,
    ADD COLUMN visitor_token CHAR(64) NOT NULL AFTER news_id,
    ADD UNIQUE KEY unique_post_like (news_id, visitor_token);
