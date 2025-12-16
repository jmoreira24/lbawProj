DROP TRIGGER IF EXISTS recalc_total_on_item_change ON order_item;
DROP TRIGGER IF EXISTS update_order_total ON "order";
DROP TRIGGER IF EXISTS check_cart_quantity ON shopping_cart_item;
DROP TRIGGER IF EXISTS check_duplicate_review ON review;
DROP TRIGGER IF EXISTS order_status_notification ON "order";
DROP TRIGGER IF EXISTS check_duplicate_wishlist_item ON wishlist_item;
DROP TRIGGER IF EXISTS check_duplicate_cart_item ON shopping_cart_item;
DROP TRIGGER IF EXISTS check_order_status_change ON "order";
DROP TRIGGER IF EXISTS decrease_stock_on_order ON order_item;
DROP TRIGGER IF EXISTS product_search_update ON product;

DROP FUNCTION IF EXISTS recalculate_order_total() CASCADE;
DROP FUNCTION IF EXISTS calculate_order_total() CASCADE;
DROP FUNCTION IF EXISTS validate_cart_quantity() CASCADE;
DROP FUNCTION IF EXISTS prevent_duplicate_review() CASCADE;
DROP FUNCTION IF EXISTS create_order_notification() CASCADE;
DROP FUNCTION IF EXISTS prevent_duplicate_wishlist_items() CASCADE;
DROP FUNCTION IF EXISTS prevent_duplicate_cart_items() CASCADE;
DROP FUNCTION IF EXISTS prevent_backward_order_status() CASCADE;
DROP FUNCTION IF EXISTS decrease_product_stock() CASCADE;
DROP FUNCTION IF EXISTS product_search_update() CASCADE;

DROP TABLE IF EXISTS customer_notification CASCADE;
DROP TABLE IF EXISTS buyer_notification CASCADE;
DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS review CASCADE;
DROP TABLE IF EXISTS order_item CASCADE;
DROP TABLE IF EXISTS "order" CASCADE;
DROP TABLE IF EXISTS shopping_cart_item CASCADE;
DROP TABLE IF EXISTS shopping_cart CASCADE;
DROP TABLE IF EXISTS wishlist_item CASCADE;
DROP TABLE IF EXISTS wishlist CASCADE;
DROP TABLE IF EXISTS product CASCADE;
DROP TABLE IF EXISTS category CASCADE;
DROP TABLE IF EXISTS password_reset_tokens CASCADE;
DROP TABLE IF EXISTS customer CASCADE;
DROP TABLE IF EXISTS administrator CASCADE;

DROP TYPE IF EXISTS order_status CASCADE;
DROP TYPE IF EXISTS buyer_notification_type CASCADE;
DROP TYPE IF EXISTS customer_notification_type CASCADE;



-- ENUM types

CREATE TYPE order_status AS ENUM (
    'processing',
    'ready_for_shipment',
    'shipped',
    'delivered',
    'cancelled'
);

CREATE TYPE buyer_notification_type AS ENUM (
    'payment_approved',
    'order_processing',
    'order_ready_for_shipment',
    'order_shipped',
    'order_delivered',
    'order_cancelled'
);

CREATE TYPE customer_notification_type AS ENUM (
    'product_in_wishlist_available',
    'product_on_cart_price_change',
    'account_blocked',
    'account_unblocked'
);



-- Tables

CREATE TABLE administrator (
    id SERIAL PRIMARY KEY,
    email TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    password TEXT NOT NULL
);

CREATE TABLE customer (
    id SERIAL PRIMARY KEY,
    email TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    password TEXT NOT NULL,
    image_url TEXT,
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    is_blocked BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE password_reset_tokens (
    email TEXT PRIMARY KEY,
    token TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE category (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE product (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    price NUMERIC(10,2) NOT NULL CHECK (price > 0),
    stock INTEGER NOT NULL CHECK (stock >= 0),
    description TEXT NOT NULL,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    image_url TEXT NOT NULL,
    category_id INTEGER NOT NULL REFERENCES category(id) ON DELETE RESTRICT,
    tsvectors TSVECTOR
);

CREATE TABLE wishlist (
    id SERIAL PRIMARY KEY,
    customer_id INTEGER NOT NULL UNIQUE REFERENCES customer(id) ON DELETE CASCADE
);

CREATE TABLE wishlist_item (
    wishlist_id INTEGER REFERENCES wishlist(id) ON DELETE CASCADE,
    product_id INTEGER REFERENCES product(id) ON DELETE CASCADE,
    PRIMARY KEY (wishlist_id, product_id)
);

CREATE TABLE shopping_cart (
    id SERIAL PRIMARY KEY,
    customer_id INTEGER NOT NULL UNIQUE REFERENCES customer(id) ON DELETE CASCADE
);

CREATE TABLE shopping_cart_item (
    shopping_cart_id INTEGER REFERENCES shopping_cart(id) ON DELETE CASCADE,
    product_id INTEGER REFERENCES product(id) ON DELETE CASCADE,
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    price_when_added NUMERIC(10,2) NOT NULL CHECK (price_when_added > 0),
    PRIMARY KEY (shopping_cart_id, product_id)
);

CREATE TABLE "order" (
    id SERIAL PRIMARY KEY,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status order_status NOT NULL DEFAULT 'processing',
    total_price NUMERIC(10,2) NOT NULL CHECK (total_price >= 0) DEFAULT 0,
    customer_id INTEGER NOT NULL REFERENCES customer(id) ON DELETE RESTRICT
);

CREATE TABLE order_item (
    order_id INTEGER REFERENCES "order"(id) ON DELETE CASCADE,
    product_id INTEGER REFERENCES product(id) ON DELETE RESTRICT,
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    unit_price NUMERIC(10,2) NOT NULL CHECK (unit_price > 0),
    PRIMARY KEY (order_id, product_id)
);

CREATE TABLE review (
    id SERIAL PRIMARY KEY,
    rating INTEGER NOT NULL CHECK (rating >= 1 AND rating <= 5),
    content TEXT NOT NULL,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    customer_id INTEGER REFERENCES customer(id) ON DELETE SET NULL,
    product_id INTEGER NOT NULL REFERENCES product(id) ON DELETE CASCADE,
    UNIQUE (customer_id, product_id)
);

CREATE TABLE notification (
    id SERIAL PRIMARY KEY,
    description TEXT NOT NULL,
    creation_date DATE NOT NULL DEFAULT CURRENT_DATE,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    customer_id INTEGER NOT NULL REFERENCES customer(id) ON DELETE CASCADE
);

CREATE TABLE buyer_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
    type buyer_notification_type NOT NULL
);

CREATE TABLE customer_notification (
    id INTEGER PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
    type customer_notification_type NOT NULL
);



-- Performance Indices

CREATE INDEX idx_order_item_order ON order_item(order_id);
CLUSTER order_item USING idx_order_item_order;

CREATE INDEX idx_order_customer_date ON "order"(customer_id, creation_date DESC);
CLUSTER "order" USING idx_order_customer_date;

CREATE INDEX idx_review_product_date ON review(product_id, creation_date DESC);
CLUSTER review USING idx_review_product_date;

CREATE INDEX idx_notification_customer_date ON notification(customer_id, creation_date DESC);



-- Full-text Search Indices

CREATE FUNCTION product_search_update() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
            setweight(to_tsvector('english', NEW.name), 'A') ||
            setweight(to_tsvector('english', NEW.description), 'B')
        );
    END IF;
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.name <> OLD.name OR NEW.description <> OLD.description) THEN
            NEW.tsvectors = (
                setweight(to_tsvector('english', NEW.name), 'A') ||
                setweight(to_tsvector('english', NEW.description), 'B')
            );
        END IF;
    END IF;
    RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER product_search_update
    BEFORE INSERT OR UPDATE ON product
    FOR EACH ROW
    EXECUTE PROCEDURE product_search_update();

CREATE INDEX idx_product_search ON product USING GIN(tsvectors);



-- Triggers

CREATE FUNCTION decrease_product_stock() RETURNS TRIGGER AS $$
BEGIN
    UPDATE product
    SET stock = stock - NEW.quantity
    WHERE id = NEW.product_id;
    
    IF (SELECT stock FROM product WHERE id = NEW.product_id) < 0 THEN
        RAISE EXCEPTION 'Insufficient stock for product %', NEW.product_id;
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER decrease_stock_on_order
    AFTER INSERT ON order_item
    FOR EACH ROW
    EXECUTE PROCEDURE decrease_product_stock();

CREATE FUNCTION prevent_backward_order_status() RETURNS TRIGGER AS $$
DECLARE
    old_status_order INTEGER;
    new_status_order INTEGER;
BEGIN
    old_status_order := CASE OLD.status
        WHEN 'processing' THEN 1
        WHEN 'ready_for_shipment' THEN 2
        WHEN 'shipped' THEN 3
        WHEN 'delivered' THEN 4
        WHEN 'cancelled' THEN 5
    END;
    
    new_status_order := CASE NEW.status
        WHEN 'processing' THEN 1
        WHEN 'ready_for_shipment' THEN 2
        WHEN 'shipped' THEN 3
        WHEN 'delivered' THEN 4
        WHEN 'cancelled' THEN 5
    END;
    
    IF NEW.status = 'cancelled' AND OLD.status IN ('processing', 'ready_for_shipment') THEN
        RETURN NEW;
    END IF;
    
    IF new_status_order < old_status_order AND NEW.status <> 'cancelled' THEN
        RAISE EXCEPTION 'Cannot move order status backward from % to %', OLD.status, NEW.status;
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_order_status_change
    BEFORE UPDATE ON "order"
    FOR EACH ROW
    WHEN (OLD.status IS DISTINCT FROM NEW.status)
    EXECUTE PROCEDURE prevent_backward_order_status();

CREATE FUNCTION prevent_duplicate_cart_items() RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM shopping_cart_item
        WHERE shopping_cart_id = NEW.shopping_cart_id
        AND product_id = NEW.product_id
    ) THEN
        RAISE EXCEPTION 'Product already exists in shopping cart. Update quantity instead.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_duplicate_cart_item
    BEFORE INSERT ON shopping_cart_item
    FOR EACH ROW
    EXECUTE PROCEDURE prevent_duplicate_cart_items();

CREATE FUNCTION prevent_duplicate_wishlist_items() RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM wishlist_item
        WHERE wishlist_id = NEW.wishlist_id
        AND product_id = NEW.product_id
    ) THEN
        RAISE EXCEPTION 'Product already exists in wishlist.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_duplicate_wishlist_item
    BEFORE INSERT ON wishlist_item
    FOR EACH ROW
    EXECUTE PROCEDURE prevent_duplicate_wishlist_items();

CREATE FUNCTION notify_price_change() RETURNS TRIGGER AS $$
DECLARE
    current_price NUMERIC(10,2);
    notification_id INTEGER;
    cart_customer_id INTEGER;
BEGIN
    -- Get the current price from the product table
    SELECT price INTO current_price
    FROM product
    WHERE id = NEW.product_id;
    
    -- Check if price has changed
    IF OLD.price_when_added != current_price THEN
        -- Get customer_id from shopping_cart
        SELECT customer_id INTO cart_customer_id
        FROM shopping_cart
        WHERE id = NEW.shopping_cart_id;
        
        -- Create notification
        INSERT INTO notification (description, customer_id)
        VALUES (
            'The price of a product in your cart has changed from €' || 
            OLD.price_when_added || ' to €' || current_price,
            cart_customer_id
        )
        RETURNING id INTO notification_id;
        
        -- Link to customer_notification table
        INSERT INTO customer_notification (id, type)
        VALUES (notification_id, 'product_on_cart_price_change');
        
        -- Update the price_when_added to current price
        NEW.price_when_added := current_price;
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_price_change_on_cart
    BEFORE UPDATE ON shopping_cart_item
    FOR EACH ROW
    EXECUTE PROCEDURE notify_price_change();

CREATE FUNCTION check_product_price_change() RETURNS TRIGGER AS $$
BEGIN
    -- If product price changed, update all cart items with this product
    IF OLD.price != NEW.price THEN
        UPDATE shopping_cart_item
        SET price_when_added = price_when_added -- Trigger the notify_price_change function
        WHERE product_id = NEW.id
        AND price_when_added != NEW.price;
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER product_price_update
    AFTER UPDATE ON product
    FOR EACH ROW
    WHEN (OLD.price IS DISTINCT FROM NEW.price)
    EXECUTE PROCEDURE check_product_price_change();

CREATE FUNCTION create_order_notification() RETURNS TRIGGER AS $$
DECLARE
    notification_desc TEXT;
    notification_type buyer_notification_type;
    notification_id INTEGER;
BEGIN
    CASE NEW.status
        WHEN 'processing' THEN
            notification_desc := 'Your order #' || NEW.id || ' is now being processed.';
            notification_type := 'order_processing';
        WHEN 'ready_for_shipment' THEN
            notification_desc := 'Your order #' || NEW.id || ' is ready for shipment.';
            notification_type := 'order_ready_for_shipment';
        WHEN 'shipped' THEN
            notification_desc := 'Your order #' || NEW.id || ' has been shipped.';
            notification_type := 'order_shipped';
        WHEN 'delivered' THEN
            notification_desc := 'Your order #' || NEW.id || ' has been delivered.';
            notification_type := 'order_delivered';
        WHEN 'cancelled' THEN
            notification_desc := 'Your order #' || NEW.id || ' has been cancelled.';
            notification_type := 'order_cancelled';
        ELSE
            RETURN NEW;
    END CASE;
    
    IF TG_OP = 'INSERT' OR (TG_OP = 'UPDATE' AND OLD.status IS DISTINCT FROM NEW.status) THEN
        INSERT INTO notification (description, customer_id)
        VALUES (notification_desc, NEW.customer_id)
        RETURNING id INTO notification_id;
        
        INSERT INTO buyer_notification (id, type)
        VALUES (notification_id, notification_type);
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER order_status_notification
    AFTER INSERT OR UPDATE ON "order"
    FOR EACH ROW
    EXECUTE PROCEDURE create_order_notification();

CREATE FUNCTION prevent_duplicate_review() RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM review
        WHERE customer_id = NEW.customer_id
        AND product_id = NEW.product_id
    ) THEN
        RAISE EXCEPTION 'Customer has already reviewed this product.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_duplicate_review
    BEFORE INSERT ON review
    FOR EACH ROW
    EXECUTE PROCEDURE prevent_duplicate_review();

CREATE FUNCTION validate_cart_quantity() RETURNS TRIGGER AS $$
DECLARE
    available_stock INTEGER;
BEGIN
    SELECT stock INTO available_stock
    FROM product
    WHERE id = NEW.product_id;
    
    IF NEW.quantity > available_stock THEN
        RAISE EXCEPTION 'Requested quantity (%) exceeds available stock (%)', NEW.quantity, available_stock;
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_cart_quantity
    BEFORE INSERT OR UPDATE ON shopping_cart_item
    FOR EACH ROW
    EXECUTE PROCEDURE validate_cart_quantity();

CREATE FUNCTION calculate_order_total() RETURNS TRIGGER AS $$
DECLARE
    calculated_total NUMERIC(10,2);
BEGIN
    SELECT COALESCE(SUM(quantity * unit_price), 0)
    INTO calculated_total
    FROM order_item
    WHERE order_id = NEW.id;
    
    NEW.total_price := calculated_total;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER update_order_total
    BEFORE INSERT OR UPDATE ON "order"
    FOR EACH ROW
    EXECUTE PROCEDURE calculate_order_total();

CREATE FUNCTION recalculate_order_total() RETURNS TRIGGER AS $$
BEGIN
    UPDATE "order"
    SET total_price = (
        SELECT COALESCE(SUM(quantity * unit_price), 0)
        FROM order_item
        WHERE order_id = COALESCE(NEW.order_id, OLD.order_id)
    )
    WHERE id = COALESCE(NEW.order_id, OLD.order_id);
    
    RETURN COALESCE(NEW, OLD);
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER recalc_total_on_item_change
    AFTER INSERT OR UPDATE OR DELETE ON order_item
    FOR EACH ROW
    EXECUTE PROCEDURE recalculate_order_total();
